<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Rating;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RatingController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pesanan_id' => 'nullable|exists:pesanans,id',
            'produk_id' => ['required', 'integer', Rule::exists('produks', 'id')->where('status', true)],
            'nama' => 'required|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|string|max:500',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'produk_id.required' => 'Pilih ikan dari katalog yang ingin Anda ulas.',
            'produk_id.exists' => 'Ikan yang dipilih tidak tersedia di katalog.',
            'nama.required' => 'Nama wajib diisi sebelum mengirim ulasan.',
            'rating.required' => 'Silakan pilih jumlah bintang setelah mengisi nama.',
            'rating.integer' => 'Rating harus berupa jumlah bintang yang valid.',
            'rating.min' => 'Rating minimal 1 bintang.',
            'rating.max' => 'Rating maksimal 5 bintang.',
            'komentar.required' => 'Ulasan wajib diisi.',
            'foto.image' => 'Foto ulasan harus berupa gambar.',
            'foto.mimes' => 'Foto ulasan harus berformat JPG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        if (! empty($validated['pesanan_id']) && Rating::where('pesanan_id', $validated['pesanan_id'])->exists()) {
            return back()->with('error', 'Anda sudah memberikan ulasan untuk pesanan ini.');
        }

        $fotoPath = $request->hasFile('foto')
            ? $request->file('foto')->store('ratings', 'public')
            : null;

        Rating::create([
            'produk_id' => $validated['produk_id'],
            'pesanan_id' => $validated['pesanan_id'] ?? null,
            'nama' => $validated['nama'],
            'rating' => $validated['rating'],
            'komentar' => $validated['komentar'],
            'foto' => $fotoPath,
            'status' => 'pending', // Harus di-approve admin dulu
        ]);

        return back()->with('success', 'Terima kasih! Ulasan Anda akan tampil setelah disetujui admin.');
    }
}
