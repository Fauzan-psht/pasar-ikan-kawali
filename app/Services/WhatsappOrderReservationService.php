<?php

namespace App\Services;

use App\Models\DetailPesanan;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\ProfilPasar;
use App\Models\StokMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class WhatsappOrderReservationService
{
    /**
     * @param  array<string, array<string, mixed>>  $cart
     */
    public function createReservation(array $cart, string $customerName, string $address): Pesanan
    {
        if (! ProfilPasar::current()->whatsapp_url_number) {
            throw ValidationException::withMessages([
                'whatsapp' => 'Nomor WhatsApp Admin belum diatur.',
            ]);
        }

        return DB::transaction(function () use ($cart, $customerName, $address): Pesanan {
            $items = [];

            foreach ($cart as $cartKey => $details) {
                if (! is_array($details)) {
                    throw ValidationException::withMessages([
                        'cart' => 'Data produk di keranjang tidak valid. Silakan muat ulang keranjang.',
                    ]);
                }

                $productId = $details['produk_id'] ?? explode('_', (string) $cartKey, 2)[0];
                $quantity = $details['qty'] ?? null;
                $unit = $details['satuan'] ?? null;

                if (! is_numeric($productId) || ! is_numeric($quantity) || ! in_array($unit, ['kg', 'ekor'], true)) {
                    throw ValidationException::withMessages([
                        'cart' => 'Data produk di keranjang tidak valid. Silakan muat ulang keranjang.',
                    ]);
                }

                $product = Produk::query()->lockForUpdate()->find((int) $productId);
                $quantity = (float) $quantity;

                if (
                    ! $product
                    || $quantity < ($unit === 'kg' ? 0.5 : 1)
                    || ($unit === 'ekor' && floor($quantity) !== $quantity)
                ) {
                    throw ValidationException::withMessages([
                        'cart' => 'Data jumlah produk tidak valid.',
                    ]);
                }

                if ($product->stok < $quantity) {
                    throw ValidationException::withMessages([
                        'cart' => "Stok {$product->nama} tidak mencukupi.",
                    ]);
                }

                $price = $product->hargaUntukSatuan($unit);
                $items[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'unit' => $unit,
                    'price' => $price,
                    'subtotal' => $price * $quantity,
                ];
            }

            usort($items, fn (array $first, array $second): int => $first['product']->id <=> $second['product']->id);
            $total = array_sum(array_column($items, 'subtotal'));

            $order = Pesanan::create([
                'nomor' => Pesanan::generateNomor(),
                'guest_name' => $customerName,
                'alamat' => $address,
                'metode_pengambilan' => 'kirim',
                'subtotal' => $total,
                'ongkir' => 0,
                'total' => $total,
                'status' => 'pending_whatsapp',
                'whatsapp_expires_at' => now()->addMinutes(15),
                'catatan' => 'Menunggu konfirmasi pengiriman pesanan melalui WhatsApp.',
            ]);

            foreach ($items as $item) {
                $product = $item['product'];

                DetailPesanan::create([
                    'pesanan_id' => $order->id,
                    'produk_id' => $product->id,
                    'nama_snapshot' => $product->nama,
                    'qty' => $item['quantity'],
                    'satuan_snapshot' => $item['unit'],
                    'harga_snapshot' => $item['price'],
                    'subtotal' => $item['subtotal'],
                ]);

                $product->decrement('stok', $item['quantity']);

                StokMovement::create([
                    'produk_id' => $product->id,
                    'tipe' => 'reservasi',
                    'qty' => $item['quantity'],
                    'source_type' => Pesanan::class,
                    'source_id' => $order->id,
                    'user_id' => null,
                    'alasan' => 'Reservasi pesanan melalui checkout WhatsApp',
                ]);
            }

            return $order->load('details.produk');
        }, attempts: 3);
    }

    public function confirmReservation(int $orderId): ?Pesanan
    {
        return DB::transaction(function () use ($orderId): ?Pesanan {
            $order = Pesanan::query()->lockForUpdate()->find($orderId);

            if (! $order || $order->status !== 'pending_whatsapp') {
                return null;
            }

            if ($order->whatsapp_expires_at === null || $order->whatsapp_expires_at->isPast()) {
                $this->releaseReservation($order, 'expired');

                return null;
            }

            $order->update(['status' => 'confirmed']);

            return $order;
        }, attempts: 3);
    }

    public function cancelReservation(int $orderId): void
    {
        DB::transaction(function () use ($orderId): void {
            $order = Pesanan::query()->lockForUpdate()->find($orderId);

            if ($order?->status === 'pending_whatsapp') {
                $this->releaseReservation($order, 'cancelled');
            }
        }, attempts: 3);
    }

    public function expireReservations(): int
    {
        $orderIds = Pesanan::query()
            ->where('status', 'pending_whatsapp')
            ->whereNotNull('whatsapp_expires_at')
            ->where('whatsapp_expires_at', '<=', now())
            ->orderBy('id')
            ->pluck('id');

        $expiredCount = 0;

        foreach ($orderIds as $orderId) {
            $expiredCount += (int) $this->expireReservation((int) $orderId);
        }

        return $expiredCount;
    }

    public function whatsappUrl(Pesanan $order): string
    {
        $order->loadMissing('details.produk');
        $message = "Halo Admin Pasar Ikan Kawali,\n\nSaya *{$order->guest_name}* ingin memesan:\n\n";

        foreach ($order->details as $detail) {
            $message .= "▪ *{$detail->nama_snapshot}*\n";
            $message .= "   {$detail->qty} {$detail->satuan_snapshot} x Rp ".number_format((float) $detail->harga_snapshot, 0, ',', '.')."\n";
            $message .= '   Subtotal: *Rp '.number_format((float) $detail->subtotal, 0, ',', '.')."*\n";

            if ($detail->produk?->slug) {
                $message .= '   Foto ikan: '.route('public.produk.detail', $detail->produk->slug)."\n";
            }

            $message .= "\n";
        }

        $message .= "--------------------------\n";
        $message .= '*Total Belanja: Rp '.number_format((float) $order->total, 0, ',', '.')."*\n\n";
        $message .= "*Nama Pemesan:* {$order->guest_name}\n";
        $message .= "*Alamat / Catatan:*\n{$order->alamat}\n\n";
        $message .= 'Mohon konfirmasi pesanan ini. Setelah pesan berhasil dikirim, kembali ke halaman keranjang dan tekan tombol konfirmasi. Pesanan yang tidak dikonfirmasi dalam 15 menit akan dibatalkan dan stok dikembalikan.';

        $number = ProfilPasar::current()->whatsapp_url_number;

        return 'https://wa.me/'.$number.'?'.http_build_query(['text' => $message], '', '&', PHP_QUERY_RFC3986);
    }

    private function expireReservation(int $orderId): bool
    {
        return DB::transaction(function () use ($orderId): bool {
            $order = Pesanan::query()->lockForUpdate()->find($orderId);

            if (
                ! $order
                || $order->status !== 'pending_whatsapp'
                || ! $order->whatsapp_expires_at
                || $order->whatsapp_expires_at->isFuture()
            ) {
                return false;
            }

            $this->releaseReservation($order, 'expired');

            return true;
        }, attempts: 3);
    }

    private function releaseReservation(Pesanan $order, string $status): void
    {
        $details = $order->details()->orderBy('produk_id')->get();

        foreach ($details as $detail) {
            if (! $detail->produk_id) {
                continue;
            }

            $product = Produk::query()->lockForUpdate()->find($detail->produk_id);

            if (! $product) {
                continue;
            }

            $product->increment('stok', $detail->qty);

            StokMovement::create([
                'produk_id' => $product->id,
                'tipe' => 'release',
                'qty' => $detail->qty,
                'source_type' => Pesanan::class,
                'source_id' => $order->id,
                'user_id' => null,
                'alasan' => $status === 'expired'
                    ? 'Reservasi WhatsApp kedaluwarsa; stok dikembalikan'
                    : 'Pesanan WhatsApp dibatalkan; stok dikembalikan',
            ]);
        }

        $order->update(['status' => $status]);
    }
}
