<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggans = Pelanggan::withCount([
            'transaksis as belanja_pos_count' => fn ($query) => $query
                ->where('kanal', 'pos')
                ->where('status', 'paid'),
            'pesanans as belanja_online_count' => fn ($query) => $query
                ->where('status', 'completed'),
        ])->latest()->get();

        return view('kasir.pelanggan.index', compact('pelanggans'));
    }

    public function show(Pelanggan $pelanggan): View
    {
        $pelanggan->loadCount([
            'transaksis as belanja_pos_count' => fn ($query) => $query
                ->where('kanal', 'pos')
                ->where('status', 'paid'),
            'pesanans as belanja_online_count' => fn ($query) => $query
                ->where('status', 'completed'),
        ]);
        $transaksis = $pelanggan->transaksis()
            ->where('kanal', 'pos')
            ->with('details')
            ->latest()
            ->take(10)
            ->get();
        $pesanans = $pelanggan->pesanans()
            ->with('details')
            ->latest()
            ->take(10)
            ->get();

        return view('kasir.pelanggan.show', compact('pelanggan', 'transaksis', 'pesanans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        Pelanggan::create($request->all());

        return back()->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        $pelanggan->update($request->all());

        return back()->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    // CATATAN: Kasir tidak memiliki method destroy() sesuai aturan modul.
}
