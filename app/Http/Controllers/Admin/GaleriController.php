<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ActivityLogger;
use App\Http\Controllers\Controller;
use App\Models\Galeri;
use App\Services\ImageService;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    public function index()
    {
        $galeris = Galeri::orderBy('urutan')->latest()->get();

        return view('admin.galeri.index', compact('galeris'));
    }

    public function store(Request $request, ImageService $imageService)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:3072',
            'urutan' => 'nullable|integer|min:0',
        ]);

        $validated['gambar'] = $imageService->store($request->file('gambar'), 'galeri', 'gambar');
        $validated['status'] = $request->boolean('status', true);
        $galeri = Galeri::create($validated);
        ActivityLogger::log('Tambah Galeri', $galeri, null, $galeri->toArray());

        return back()->with('success', 'Galeri berhasil ditambahkan.');
    }

    public function update(Request $request, Galeri $galeri, ImageService $imageService)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'urutan' => 'nullable|integer|min:0',
        ]);

        $oldImage = $galeri->gambar;
        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $imageService->store($request->file('gambar'), 'galeri', 'gambar');
        }
        $validated['status'] = $request->boolean('status');
        $before = $galeri->getOriginal();
        $galeri->update($validated);

        ActivityLogger::log('Update Galeri', $galeri, $before, $galeri->getChanges());

        if ($request->hasFile('gambar') && $oldImage && ! $imageService->delete($oldImage)) {
            return back()->with('error', 'Galeri berhasil diperbarui, tetapi foto lama gagal dihapus dari penyimpanan.');
        }

        return back()->with('success', 'Galeri berhasil diperbarui.');
    }

    public function destroy(Galeri $galeri, ImageService $imageService)
    {
        if (! $imageService->delete($galeri->gambar)) {
            return back()->with('error', 'Foto galeri gagal dihapus. Data galeri tetap disimpan.');
        }

        ActivityLogger::log('Hapus Galeri', $galeri, $galeri->toArray(), null);
        $galeri->delete();

        return back()->with('success', 'Galeri berhasil dihapus.');
    }
}
