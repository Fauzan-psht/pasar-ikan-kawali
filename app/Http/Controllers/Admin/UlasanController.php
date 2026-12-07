<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UlasanController extends Controller
{
    public function index()
    {
        // Ambil semua rating dengan relasi pesanan (jika ada)
        $ratings = Rating::with('pesanan', 'produk')->latest()->get();

        return view('admin.ulasan.index', compact('ratings'));
    }

    public function updateStatus(Request $request, Rating $rating)
    {
        $request->validate(['status' => 'required|in:pending,approved,rejected']);
        $rating->update(['status' => $request->status]);

        return back()->with('success', 'Status ulasan berhasil diperbarui.');
    }

    public function destroy(Rating $rating)
    {
        if ($rating->foto) {
            Storage::disk('public')->delete($rating->foto);
        }

        $rating->delete();

        return back()->with('success', 'Ulasan berhasil dihapus.');
    }
}
