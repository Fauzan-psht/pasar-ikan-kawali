<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;

class TransaksiController extends Controller
{
    public function index()
    {
        // Kasir hanya melihat transaksinya sendiri
        $transaksis = Transaksi::where('user_id', auth()->id())
            ->with('details')
            ->latest()
            ->get();

        return view('kasir.transaksi.index', compact('transaksis'));
    }

    public function show(Transaksi $transaksi)
    {
        abort_unless($transaksi->user_id === auth()->id(), 404);

        $transaksi->load('details', 'pelanggan');

        return view('kasir.transaksi.show', compact('transaksi'));
    }
}
