<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Services\TransactionVoidService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax() || $request->wantsJson()) {
            $columnNames = [
                'transaksis.nomor',
                'transaksis.created_at',
                'transaksis.kanal',
                'users.name',
                'pelanggans.nama',
                'transaksis.total',
                'transaksis.status',
                'actions',
                'transaksis.id',
            ];

            // Validation for DataTables request is omitted to let DataTables handle column validation automatically.

            $dataTableQuery = Transaksi::query()
                ->leftJoin('users', 'users.id', '=', 'transaksis.user_id')
                ->leftJoin('pelanggans', 'pelanggans.id', '=', 'transaksis.pelanggan_id')
                ->select('transaksis.*', 'users.name as user_name', 'pelanggans.nama as pelanggan_name');

            return DataTables::eloquent($dataTableQuery)
                ->addColumn('actions', function (Transaksi $transaksi): string {
                    $detail = '<button type="button" class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#transactionDetailModal" data-detail-url="'.e(route('admin.transaksi.show', $transaksi)).'" title="Detail"><i class="bi bi-eye"></i></button>';
                    if ($transaksi->status !== 'paid') {
                        return $detail;
                    }

                    return $detail.'<button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#voidModal" data-action="'.e(route('admin.transaksi.void', $transaksi)).'" data-nomor="'.e($transaksi->nomor).'" title="Batalkan Transaksi"><i class="bi bi-x-circle"></i> Void</button>';
                })
                ->editColumn('created_at', fn (Transaksi $transaksi): string => $transaksi->created_at
                    ->copy()
                    ->setTimezone(config('app.display_timezone'))
                    ->format('Y-m-d\TH:i:sP'))
                ->escapeColumns([])
                ->rawColumns(['actions'])
                ->toJson();
        }

        $transaksis = Transaksi::with('user', 'pelanggan')->latest()->paginate(20);

        return view('admin.transaksi.index', compact('transaksis'));
    }

    public function show(Transaksi $transaksi)
    {
        return response()->json($transaksi->load(['user', 'pelanggan', 'details.produk']));
    }

    public function void(Request $request, Transaksi $transaksi, TransactionVoidService $voidTransaction)
    {
        $validated = $request->validate([
            'void_reason' => 'required|string|max:255',
        ]);

        if (! $voidTransaction->handle($transaksi, $validated['void_reason'], (int) auth()->id())) {
            return back()->with('error', 'Transaksi ini sudah dibatalkan sebelumnya.');
        }

        return back()->with('success', 'Transaksi berhasil di-void dan stok telah dikembalikan.');
    }
}
