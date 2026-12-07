<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\DetailPesanan;
use App\Models\Payment;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\StokMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;
use Midtrans\Snap;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('public.katalog')->with('error', 'Keranjang Anda masih kosong.');
        }

        return view('public.checkout', compact('cart'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'whatsapp' => 'required|string|max:20',
            'metode_pengambilan' => 'required|in:ambil,kirim',
            'alamat' => 'required_if:metode_pengambilan,kirim|nullable|string',
            'metode_bayar' => 'required|in:tunai,qris',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('public.katalog')->with('error', 'Keranjang kosong.');
        }

        try {
            DB::beginTransaction();

            $total = 0;
            $itemsToInsert = [];

            foreach ($cart as $id => $details) {
                $produkId = $details['produk_id'] ?? $id;
                $produk = Produk::lockForUpdate()->find($produkId);
                $quantity = is_numeric($details['qty'] ?? null) ? (float) $details['qty'] : 0.0;
                $satuan = $details['satuan'] ?? ($produk->satuan ?? 'kg');

                if (! $produk || $produk->stok < $quantity) {
                    throw new \Exception("Stok untuk {$details['nama']} tidak mencukupi.");
                }

                $hargaSatuan = $produk->hargaUntukSatuan($satuan);
                $subtotal = $hargaSatuan * $quantity;
                $total += $subtotal;

                $itemsToInsert[] = [
                    'produk_id' => $produk->id,
                    'nama_snapshot' => $produk->nama,
                    'qty' => $quantity,
                    'satuan_snapshot' => $satuan,
                    'harga_snapshot' => $hargaSatuan,
                    'subtotal' => $subtotal,
                ];

                $produk->decrement('stok', $quantity);
            }

            $pelanggan = Pelanggan::firstOrCreate(
                ['telepon' => $request->whatsapp],
                ['nama' => $request->nama, 'alamat' => $request->alamat]
            );

            $statusPesanan = $request->metode_bayar === 'qris' ? 'pending_payment' : 'confirmed';

            $pesanan = Pesanan::create([
                'nomor' => Pesanan::generateNomor(),
                'pelanggan_id' => $pelanggan->id,
                'guest_name' => $request->nama,
                'guest_phone' => $request->whatsapp,
                'alamat' => $request->metode_pengambilan === 'kirim' ? $request->alamat : null,
                'metode_pengambilan' => $request->metode_pengambilan,
                'subtotal' => $total,
                'ongkir' => 0,
                'total' => $total,
                'status' => $statusPesanan,
                'catatan' => $request->catatan,
            ]);

            foreach ($itemsToInsert as $item) {
                $item['pesanan_id'] = $pesanan->id;
                DetailPesanan::create($item);

                StokMovement::create([
                    'produk_id' => $item['produk_id'],
                    'tipe' => 'keluar',
                    'qty' => $item['qty'],
                    'source_type' => Pesanan::class,
                    'source_id' => $pesanan->id,
                    'user_id' => null,
                    'alasan' => 'Pesanan Online',
                ]);
            }

            if ($request->metode_bayar === 'qris') {
                $serverKey = trim((string) config('services.midtrans.server_key'));
                $hasMidtransKey = $serverKey !== '' && ! preg_match('/x{4,}/i', $serverKey);

                $snapToken = null;
                $provider = 'qris_gateway';
                $providerRef = 'QRIS-'.$pesanan->nomor;

                if ($hasMidtransKey) {
                    Config::$serverKey = $serverKey;
                    Config::$isProduction = (bool) config('services.midtrans.is_production');
                    Config::$isSanitized = true;
                    Config::$is3ds = true;

                    $params = [
                        'transaction_details' => [
                            'order_id' => $pesanan->nomor,
                            'gross_amount' => (int) round($total),
                        ],
                        'customer_details' => [
                            'first_name' => $request->nama,
                            'phone' => $request->whatsapp,
                        ],
                        'enabled_payments' => ['other_qris'],
                        'expiry' => [
                            'start_time' => date('Y-m-d H:i:s O'),
                            'unit' => 'minutes',
                            'duration' => 1,
                        ],
                    ];

                    $snapToken = Snap::getSnapToken($params);
                    $provider = 'midtrans';
                    $providerRef = $snapToken;
                }

                Payment::create([
                    'pesanan_id' => $pesanan->id,
                    'provider' => $provider,
                    'provider_ref' => $providerRef,
                    'metode' => 'qris',
                    'nominal' => $total,
                    'status' => 'pending',
                ]);

                DB::commit();
                session()->forget('cart');

                $redirect = redirect()->route('public.checkout.success', $pesanan->nomor)
                    ->with('success', 'Pesanan berhasil dibuat! Silakan selesaikan pembayaran QRIS dalam 60 detik.');

                if ($snapToken) {
                    $redirect->with('snap_token', $snapToken);
                }

                return $redirect;
            }

            DB::commit();
            session()->forget('cart');

            return redirect()->route('public.checkout.success', $pesanan->nomor)
                ->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran tunai saat pengambilan atau pengiriman.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal memproses pesanan: '.$e->getMessage());
        }
    }

    public function success($nomor)
    {
        $pesanan = Pesanan::with(['details', 'payments' => fn ($q) => $q->latest()])
            ->where('nomor', $nomor)
            ->firstOrFail();

        $payment = $pesanan->payments->first();
        $expiresAtMs = $pesanan->created_at->copy()->addSeconds(60)->timestamp * 1000;

        return view('public.checkout_success', compact('pesanan', 'payment', 'expiresAtMs'));
    }

    public function confirmQris($nomor)
    {
        DB::beginTransaction();
        try {
            $pesanan = Pesanan::lockForUpdate()->where('nomor', $nomor)->firstOrFail();
            $payment = Payment::where('pesanan_id', $pesanan->id)->latest()->first();

            if (in_array($pesanan->status, ['confirmed', 'processing', 'ready', 'completed'], true)) {
                DB::commit();

                return response()->json([
                    'success' => true,
                    'status' => $pesanan->status,
                    'message' => 'Pembayaran QRIS sudah dikonfirmasi.',
                ]);
            }

            $isExpired = $pesanan->status === 'expired'
                || $pesanan->status === 'cancelled'
                || now()->greaterThan($pesanan->created_at->copy()->addSeconds(60));

            if ($isExpired) {
                $this->expireOrderAndRestoreStock($pesanan, $payment);
                DB::commit();

                return response()->json([
                    'success' => false,
                    'status' => 'expired',
                    'message' => 'Batas waktu pembayaran 60 detik telah habis.',
                ], 422);
            }

            if ($payment) {
                $payment->update([
                    'status' => 'paid',
                    'paid_at' => now(),
                ]);
            }

            $pesanan->update(['status' => 'confirmed']);
            DB::commit();

            return response()->json([
                'success' => true,
                'status' => 'confirmed',
                'message' => 'Pembayaran QRIS berhasil dikonfirmasi! Pesanan Anda sedang diproses.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Gagal memverifikasi pembayaran: '.$e->getMessage(),
            ], 500);
        }
    }

    public function expire($nomor)
    {
        DB::beginTransaction();
        try {
            $pesanan = Pesanan::lockForUpdate()->where('nomor', $nomor)->firstOrFail();
            $payment = Payment::where('pesanan_id', $pesanan->id)->latest()->first();

            if ($pesanan->status === 'pending_payment') {
                $this->expireOrderAndRestoreStock($pesanan, $payment);
            }

            DB::commit();

            return response()->json(['status' => $pesanan->status]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['status' => 'error'], 500);
        }
    }

    public function track(Request $request)
    {
        $pesanan = null;
        if ($request->has('nomor')) {
            $request->validate(['nomor' => 'required|string']);
            $pesanan = Pesanan::where('nomor', $request->nomor)->with('details')->first();
            if (! $pesanan) {
                return back()->with('error', 'Nomor pesanan tidak ditemukan.')->withInput();
            }
        }

        return view('public.track', compact('pesanan'));
    }

    // FUNGSI BARU: Untuk ngecek status via Javascript
    public function checkStatus($nomor)
    {
        $pesanan = Pesanan::where('nomor', $nomor)->first();
        if ($pesanan) {
            return response()->json(['status' => $pesanan->status]);
        }

        return response()->json(['status' => 'not_found'], 404);
    }

    private function expireOrderAndRestoreStock(Pesanan $pesanan, ?Payment $payment): void
    {
        if ($payment && $payment->status === 'pending') {
            $payment->update(['status' => 'failed']);
        }

        if ($pesanan->status === 'pending_payment') {
            $pesanan->update(['status' => 'expired']);

            foreach ($pesanan->details as $detail) {
                if ($detail->produk_id) {
                    Produk::where('id', $detail->produk_id)->increment('stok', $detail->qty);
                }
            }
        }
    }
}
