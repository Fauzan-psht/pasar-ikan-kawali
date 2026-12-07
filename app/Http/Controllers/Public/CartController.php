<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Services\WhatsappOrderReservationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(WhatsappOrderReservationService $reservationService): View
    {
        $reservationService->expireReservations();
        $cart = session()->get('cart', []);
        $pendingWhatsappOrder = null;
        $pendingOrderId = session('pending_whatsapp_order_id');

        if ($pendingOrderId) {
            $pendingWhatsappOrder = Pesanan::find($pendingOrderId);

            if (! $pendingWhatsappOrder || $pendingWhatsappOrder->status !== 'pending_whatsapp') {
                session()->forget('pending_whatsapp_order_id');

                if ($pendingWhatsappOrder?->status === 'expired') {
                    session()->flash('error', 'Batas konfirmasi pesanan habis. Stok sudah dikembalikan.');
                }

                $pendingWhatsappOrder = null;
            }
        }

        return view('public.cart', compact('cart', 'pendingWhatsappOrder'));
    }

    public function checkoutViaWhatsapp(
        Request $request,
        WhatsappOrderReservationService $reservationService,
    ): JsonResponse {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string', 'max:2000'],
        ]);
        $cart = session()->get('cart', []);

        if ($cart === []) {
            return response()->json(['message' => 'Keranjang Anda kosong.'], 422);
        }

        $pendingOrderId = session('pending_whatsapp_order_id');
        if ($pendingOrderId && Pesanan::whereKey($pendingOrderId)->where('status', 'pending_whatsapp')->exists()) {
            return response()->json([
                'message' => 'Selesaikan atau tunggu pesanan WhatsApp sebelumnya terlebih dahulu.',
            ], 409);
        }

        session()->forget('pending_whatsapp_order_id');

        $order = $reservationService->createReservation($cart, $validated['nama'], $validated['alamat']);
        $whatsappUrl = $reservationService->whatsappUrl($order);

        session()->forget('cart');
        session()->put('pending_whatsapp_order_id', $order->id);

        return response()->json([
            'whatsapp_url' => $whatsappUrl,
            'cart_url' => route('public.cart'),
        ]);
    }

    public function confirmWhatsappOrder(WhatsappOrderReservationService $reservationService): JsonResponse
    {
        $orderId = session('pending_whatsapp_order_id');

        if (! $orderId) {
            return response()->json(['message' => 'Tidak ada pesanan WhatsApp yang menunggu konfirmasi.'], 409);
        }

        $order = $reservationService->confirmReservation((int) $orderId);

        if (! $order) {
            session()->forget('pending_whatsapp_order_id');

            return response()->json([
                'message' => 'Waktu konfirmasi habis atau pesanan sudah tidak aktif. Stok telah dikembalikan.',
                'cart_url' => route('public.cart'),
            ], 409);
        }

        session()->forget('pending_whatsapp_order_id');

        return response()->json([
            'message' => 'Pesanan dikonfirmasi. Stok tetap dipesan.',
            'cart_url' => route('public.cart'),
        ]);
    }

    public function add(Request $request)
    {
        $validatedProduk = $request->validate([
            'produk_id' => ['required', 'exists:produks,id'],
            'satuan' => ['nullable', 'in:kg,ekor'],
        ]);

        $produk = Produk::findOrFail($validatedProduk['produk_id']);
        $satuanDipilih = $validatedProduk['satuan'] ?? $produk->satuan;

        $hargaDipilih = $produk->hargaUntukSatuan($satuanDipilih);

        $minimumQuantity = $satuanDipilih === 'kg' ? 0.5 : 1;
        $rules = ['required', 'numeric', 'min:'.$minimumQuantity];
        if ($satuanDipilih === 'ekor') {
            $rules = ['required', 'integer', 'min:1'];
        }

        $request->validate(['qty' => $rules], [
            'qty.integer' => 'Jumlah produk satuan ekor harus berupa bilangan bulat.',
            'qty.min' => $satuanDipilih === 'kg'
                ? 'Jumlah minimum pembelian adalah 0,5 kg.'
                : 'Jumlah minimal pembelian adalah 1 ekor.',
        ]);

        $quantity = (float) $request->qty;

        if ($produk->stok < $quantity) {
            return back()->with('error', 'Stok tidak mencukupi!');
        }

        $cart = session()->get('cart', []);
        $cartKey = $produk->id.'_'.$satuanDipilih;

        if (isset($cart[$cartKey])) {
            $newQty = (float) $cart[$cartKey]['qty'] + $quantity;
            if ($newQty > $produk->stok) {
                return back()->with('error', 'Total jumlah melebihi stok yang tersedia!');
            }
            $cart[$cartKey]['qty'] = $newQty;
        } else {
            $cart[$cartKey] = [
                'produk_id' => $produk->id,
                'nama' => $produk->nama,
                'qty' => $quantity,
                'harga' => $hargaDipilih, // Menyimpan harga sesuai pilihan
                'satuan' => $satuanDipilih,
                'foto' => $produk->foto,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('public.cart')->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    public function update(Request $request)
    {
        $validatedId = $request->validate([
            'id' => ['required', 'string'],
        ]);

        $produkId = $validatedId['id'];
        $cart = session()->get('cart', []);

        if (! isset($cart[$produkId])) {
            return response()->json(['message' => 'Produk tidak ditemukan di keranjang.'], 404);
        }

        $realProdukId = $cart[$produkId]['produk_id'] ?? $produkId;
        $produk = Produk::findOrFail($realProdukId);

        $satuan = $cart[$produkId]['satuan'] ?? $produk->satuan;
        $minimumQuantity = $satuan === 'kg' ? 0.5 : 1;
        $rules = ['required', 'numeric', 'min:'.$minimumQuantity, 'max:'.$produk->stok];
        if ($satuan === 'ekor') {
            $rules = ['required', 'integer', 'min:1', 'max:'.$produk->stok];
        }

        $request->validate(['qty' => $rules], [
            'qty.integer' => 'Jumlah produk satuan ekor harus berupa bilangan bulat.',
            'qty.min' => $satuan === 'kg'
                ? 'Jumlah minimum pembelian adalah 0,5 kg.'
                : 'Jumlah minimal pembelian adalah 1 ekor.',
            'qty.max' => 'Jumlah melebihi stok tersedia.',
        ]);

        $cart[$produkId]['qty'] = (float) $request->qty;
        session()->put('cart', $cart);

        return response()->json(['success' => true]);
    }

    public function remove(Request $request)
    {
        if ($request->id) {
            $cart = session()->get('cart', []);
            if (isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }

            return response()->json(['success' => true]);
        }
    }
}
