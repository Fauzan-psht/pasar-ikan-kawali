<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggans = Pelanggan::with([
            'transaksis' => fn ($query) => $query->latest()->limit(10)->with('details.produk'),
            'pesanans' => fn ($query) => $query->latest()->limit(10)->with('details.produk'),
        ])
            ->withCount(['transaksis', 'pesanans'])
            ->withSum([
                'transaksis as total_belanja_pos' => fn ($query) => $query->where('status', 'paid'),
            ], 'total')
            ->withSum('pesanans as total_order_online', 'total')
            ->latest()
            ->get();

        return view('admin.pelanggan.index', compact('pelanggans'));
    }
}
