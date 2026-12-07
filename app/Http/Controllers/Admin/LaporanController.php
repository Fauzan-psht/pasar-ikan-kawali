<?php

namespace App\Http\Controllers\Admin;

use App\Exports\LaporanExport;
use App\Http\Controllers\Controller;
use App\Models\DetailTransaksi;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        $totalOmzet = Transaksi::where('status', 'paid')
            ->whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59'])
            ->sum('total');

        $totalTransaksi = Transaksi::where('status', 'paid')
            ->whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59'])
            ->count();

        $totalDiskon = DetailTransaksi::whereHas('transaksi', function ($q) use ($startDate, $endDate) {
            $q->where('status', 'paid')->whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59']);
        })->selectRaw('COALESCE(SUM((harga_asli_snapshot - harga_snapshot) * qty), 0) as total')->value('total') ?? 0;
        $totalHpp = DetailTransaksi::whereHas('transaksi', function ($q) use ($startDate, $endDate) {
            $q->where('status', 'paid')->whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59']);
        })->selectRaw('COALESCE(SUM(harga_modal_snapshot * qty), 0) as total')->value('total') ?? 0;
        $labaKotor = $totalOmzet - $totalHpp;
        // Biaya operasional belum dicatat di modul akuntansi, sehingga laba bersih
        // sementara dihitung sebagai laba kotor dikurangi biaya operasional Rp 0.
        $totalBiayaOperasional = 0;
        $labaBersih = $labaKotor - $totalBiayaOperasional;

        $produkTerlaris = DetailTransaksi::select('produk_id', 'nama_snapshot', DB::raw('SUM(qty) as total_qty'), DB::raw('SUM(subtotal) as total_pendapatan'), DB::raw('SUM((harga_asli_snapshot - harga_snapshot) * qty) as total_diskon'), DB::raw('SUM(harga_modal_snapshot * qty) as total_hpp'), DB::raw('SUM(subtotal - (harga_modal_snapshot * qty)) as laba_kotor'))
            ->whereHas('transaksi', function ($q) use ($startDate, $endDate) {
                $q->where('status', 'paid')
                    ->whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59']);
            })
            ->groupBy('produk_id', 'nama_snapshot')
            ->orderByDesc('total_qty')
            ->take(10)
            ->get();

        $grafik = DetailTransaksi::join('transaksis', 'transaksis.id', '=', 'detail_transaksis.transaksi_id')
            ->selectRaw('DATE(transaksis.created_at) as tanggal, COUNT(DISTINCT transaksis.id) as jumlah_transaksi, SUM(detail_transaksis.qty) as total_item, SUM(detail_transaksis.subtotal) as omzet, SUM((detail_transaksis.harga_asli_snapshot - detail_transaksis.harga_snapshot) * detail_transaksis.qty) as diskon, SUM(detail_transaksis.harga_modal_snapshot * detail_transaksis.qty) as hpp, SUM(detail_transaksis.subtotal - (detail_transaksis.harga_modal_snapshot * detail_transaksis.qty)) as laba_kotor')
            ->where('transaksis.status', 'paid')
            ->whereBetween('transaksis.created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59'])
            ->groupByRaw('DATE(transaksis.created_at)')
            ->orderBy('tanggal')
            ->get();

        return view('admin.laporan.index', compact(
            'startDate', 'endDate', 'totalOmzet', 'totalTransaksi', 'totalDiskon', 'totalHpp', 'totalBiayaOperasional', 'labaKotor', 'labaBersih', 'produkTerlaris', 'grafik'
        ));
    }

    public function exportExcel(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        return Excel::download(new LaporanExport($startDate, $endDate), 'Laporan_Penjualan_'.$startDate.'_sd_'.$endDate.'.xlsx');
    }
}
