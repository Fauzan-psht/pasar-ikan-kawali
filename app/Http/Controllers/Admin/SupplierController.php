<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::withSum('stokMasukDetails', 'qty')->with('stokMasukDetails.produk', 'stokMasukDetails.stokMasuk')->latest()->get();

        return view('admin.supplier.index', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'telepon' => ['required', 'regex:/^[0-9]{1,13}$/'],
            'alamat' => 'nullable|string',
        ], [
            'nama.required' => 'Nama supplier wajib diisi.',
            'telepon.required' => 'Nomor telepon supplier wajib diisi.',
            'telepon.regex' => 'Nomor telepon hanya boleh berisi angka dan maksimal 13 digit.',
        ]);

        Supplier::create($validated);

        return back()->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'telepon' => ['required', 'regex:/^[0-9]{1,13}$/'],
            'alamat' => 'nullable|string',
            'status' => 'boolean',
        ], [
            'nama.required' => 'Nama supplier wajib diisi.',
            'telepon.required' => 'Nomor telepon supplier wajib diisi.',
            'telepon.regex' => 'Nomor telepon hanya boleh berisi angka dan maksimal 13 digit.',
        ]);

        $supplier->update([
            'nama' => $validated['nama'],
            'telepon' => $validated['telepon'],
            'alamat' => $validated['alamat'] ?? null,
            'status' => $request->has('status') ? 1 : 0,
        ]);

        return back()->with('success', 'Data supplier berhasil diperbarui.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return back()->with('success', 'Supplier berhasil dihapus.');
    }
}
