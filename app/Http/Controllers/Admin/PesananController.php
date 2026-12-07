<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Services\WhatsappOrderReservationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index()
    {
        $pesanans = Pesanan::latest()->paginate(15);

        return view('admin.pesanan.index', compact('pesanans'));
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load('details.produk', 'pelanggan');

        return view('admin.pesanan.show', compact('pesanan'));
    }

    public function updateStatus(
        Request $request,
        Pesanan $pesanan,
        WhatsappOrderReservationService $reservationService,
    ): RedirectResponse {
        $allowedStatuses = $pesanan->status === 'pending_whatsapp'
            ? 'pending_whatsapp,confirmed,processing,ready,completed,cancelled'
            : 'pending_payment,confirmed,processing,ready,completed,cancelled';

        $request->validate([
            'status' => ['required', 'in:'.$allowedStatuses],
        ]);

        if ($pesanan->status === 'pending_whatsapp' && $request->status === 'cancelled') {
            $reservationService->cancelReservation($pesanan->id);
        } else {
            $pesanan->update(['status' => $request->status]);
        }

        return back()->with('success', 'Status pesanan berhasil diperbarui menjadi: '.strtoupper($request->status));
    }
}
