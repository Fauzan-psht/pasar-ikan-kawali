<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ActivityLogger;
use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::with('kategori');

        if ($request->filled('q')) {
            $query->where('nama', 'like', '%'.$request->q.'%');
        }

        if ($request->ajax() || $request->wantsJson()) {
            $tableQuery = Produk::query()
                ->leftJoin('kategoris', 'kategoris.id', '=', 'produks.kategori_id')
                ->select('produks.*', 'kategoris.nama as kategori_nama');

            return DataTables::eloquent($tableQuery)
                ->addColumn('actions', fn (Produk $produk) => '<button class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></button>')
                ->rawColumns(['actions'])
                ->toJson();
        }

        $produks = $query->orderByDesc('created_at')->orderByDesc('id')->get();
        $kategoris = Kategori::where('status', true)->orderBy('tipe')->orderBy('nama')->get();

        return view('admin.produk.index', compact('produks', 'kategoris'));
    }

    public function create()
    {
        $kategoris = Kategori::where('status', true)->orderBy('tipe')->orderBy('nama')->get();

        return view('admin.produk.create', compact('kategoris'));
    }

    public function show(Produk $produk)
    {
        return response()->json($produk->load('kategori'));
    }

    public function store(Request $request)
    {
        $this->normalizeCurrencyInputs($request);

        $validated = $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'tipe_produk' => 'required|in:konsumsi,benih',
            'satuan' => 'required|in:kg,ekor',
            'harga_jual' => 'required|numeric|min:1',
            'harga_jual_kg' => 'nullable|numeric|min:0',
            'harga_modal' => 'nullable|numeric|min:0',
            'stok' => 'required|numeric|min:0',
            'stok_minimum' => 'required|numeric|min:0',
            'status' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($request->nama).'-'.Str::random(4);
        $validated['harga_modal'] = $validated['harga_modal'] ?? 0;
        if ((float) $validated['harga_jual'] < (float) $validated['harga_modal']) {
            return back()->withErrors(['harga_jual' => 'Harga jual tidak boleh lebih kecil dari harga modal agar tidak rugi.'])->withInput();
        }
        $validated['status'] = $request->has('status') ? 1 : 0;

        if ($request->hasFile('foto')) {
            $validated['foto'] = $this->storeOptimizedImage($request->file('foto'));
        }

        $produk = Produk::create($validated);
        ActivityLogger::log('Tambah Produk Baru', $produk, null, $produk->toArray());

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit(Produk $produk)
    {
        $kategoris = Kategori::where('status', true)->orderBy('tipe')->orderBy('nama')->get();

        return view('admin.produk.edit', compact('produk', 'kategoris'));
    }

    public function update(Request $request, Produk $produk, ImageService $imageService)
    {
        $this->normalizeCurrencyInputs($request);

        $validated = $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'tipe_produk' => 'required|in:konsumsi,benih',
            'satuan' => 'required|in:kg,ekor',
            'harga_jual' => 'required|numeric|min:1',
            'harga_jual_kg' => 'nullable|numeric|min:0',
            'harga_modal' => 'nullable|numeric|min:0',
            'stok' => 'required|numeric|min:0',
            'stok_minimum' => 'required|numeric|min:0',
            'status' => 'boolean',
        ]);

        $validated['harga_modal'] = $validated['harga_modal'] ?? 0;
        if ((float) $validated['harga_jual'] < (float) $validated['harga_modal']) {
            return back()->withErrors(['harga_jual' => 'Harga jual tidak boleh lebih kecil dari harga modal agar tidak rugi.'])->withInput();
        }
        $validated['status'] = $request->has('status') ? 1 : 0;
        $oldImage = $produk->foto;
        $replacingImage = $request->hasFile('foto');

        if ($replacingImage) {
            $validated['foto'] = $this->storeOptimizedImage($request->file('foto'));
        }

        $before = $produk->getOriginal();
        $produk->update($validated);

        ActivityLogger::log('Update Produk', $produk, $before, $produk->getChanges());

        if ($replacingImage && $oldImage && ! $imageService->delete($oldImage)) {
            return redirect()->route('admin.produk.index')->with('error', 'Produk berhasil diperbarui, tetapi foto lama gagal dihapus dari penyimpanan.');
        }

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Produk $produk, ImageService $imageService)
    {
        if ($produk->foto && ! $imageService->delete($produk->foto)) {
            return back()->with('error', 'Foto produk gagal dihapus. Data produk tetap disimpan.');
        }

        if ($produk->detailTransaksis()->count() > 0 || $produk->detailPesanans()->count() > 0) {
            $before = $produk->toArray();
            $produk->update(['status' => false, 'foto' => null]);
            ActivityLogger::log('Nonaktifkan Produk (Ada Histori)', $produk, $before, ['status' => false, 'foto' => null]);

            return back()->with('success', 'Produk memiliki riwayat transaksi, sehingga dinonaktifkan. Foto produk juga sudah dihapus.');
        }

        ActivityLogger::log('Hapus Produk', $produk, $produk->toArray(), null);

        $produk->delete();

        return back()->with('success', 'Produk berhasil dihapus!');
    }

    private function storeOptimizedImage($file): string
    {
        $source = imagecreatefromstring(file_get_contents($file->getRealPath()));
        $width = imagesx($source);
        $height = imagesy($source);
        $maxWidth = 1920;
        $newWidth = min($width, $maxWidth);
        $newHeight = (int) round($height * ($newWidth / $width));
        $canvas = imagecreatetruecolor($newWidth, $newHeight);
        $white = imagecolorallocate($canvas, 255, 255, 255);
        imagefill($canvas, 0, 0, $white);
        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        ob_start();
        imagejpeg($canvas, null, 85);
        $contents = ob_get_clean();
        imagedestroy($source);
        imagedestroy($canvas);
        $path = 'produk/'.Str::uuid().'.jpg';
        Storage::disk('public')->put($path, $contents);

        return $path;
    }

    private function normalizeCurrencyInputs(Request $request): void
    {
        foreach (['harga_jual', 'harga_jual_kg', 'harga_modal'] as $field) {
            if ($request->has($field) && is_string($request->input($field))) {
                $request->merge([$field => preg_replace('/\D/', '', $request->input($field))]);
            }
        }
    }
}
