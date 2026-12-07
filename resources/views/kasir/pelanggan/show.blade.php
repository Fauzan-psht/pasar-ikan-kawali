@extends('layouts.dashboard')

@section('title', 'Detail Pelanggan')
@section('page_title', 'Detail Pelanggan')

@section('content')
<div class="panel mb-3">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
        <div>
            <div class="text-muted small">Informasi Pelanggan</div>
            <h4 class="mb-1">{{ $pelanggan->nama }}</h4>
            <div class="text-muted">{{ $pelanggan->telepon ?: 'Tidak ada nomor telepon' }}</div>
            <div class="text-muted">{{ $pelanggan->alamat ?: 'Alamat belum diisi' }}</div>
        </div>
        <a href="{{ route('kasir.pelanggan') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
        </a>
    </div>

    <div class="row g-3 mt-2">
        <div class="col-md-4">
            <div class="border rounded p-3 h-100">
                <div class="text-muted small">Total Belanja Berhasil</div>
                <div class="fs-4 fw-bold">{{ $pelanggan->belanja_pos_count + $pelanggan->belanja_online_count }} kali</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="border rounded p-3 h-100">
                <div class="text-muted small">Transaksi POS Lunas</div>
                <div class="fs-4 fw-bold">{{ $pelanggan->belanja_pos_count }} kali</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="border rounded p-3 h-100">
                <div class="text-muted small">Pesanan Online Selesai</div>
                <div class="fs-4 fw-bold">{{ $pelanggan->belanja_online_count }} kali</div>
            </div>
        </div>
    </div>
</div>

<div class="panel mb-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="panel-title m-0"><i class="bi bi-receipt text-primary"></i> Riwayat Belanja POS</div>
        <span class="text-muted small">Maksimal 10 transaksi terbaru</span>
    </div>
    <div class="table-responsive">
        <table class="table table-custom align-middle mb-0">
            <thead>
                <tr><th>Tanggal</th><th>Nomor Transaksi</th><th>Rincian Barang</th><th class="text-end">Total</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse($transaksis as $transaksi)
                    <tr>
                        <td>{{ $transaksi->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $transaksi->nomor }}</td>
                        <td>
                            @forelse($transaksi->details as $detail)
                                <div>{{ $detail->nama_snapshot }} &middot; {{ rtrim(rtrim(number_format((float) $detail->qty, 2, '.', ''), '0'), '.') }} {{ $detail->satuan_snapshot }}</div>
                            @empty
                                <span class="text-muted">Rincian barang tidak tersedia.</span>
                            @endforelse
                        </td>
                        <td class="text-end fw-semibold">Rp {{ number_format($transaksi->total, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge-soft {{ $transaksi->status === 'paid' ? 'success' : ($transaksi->status === 'void' ? 'danger' : 'warning') }}">
                                {{ $transaksi->status === 'paid' ? 'Lunas' : ($transaksi->status === 'void' ? 'Dibatalkan' : ucfirst($transaksi->status)) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada transaksi POS.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="panel">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="panel-title m-0"><i class="bi bi-bag-check text-primary"></i> Riwayat Pesanan Online</div>
        <span class="text-muted small">Maksimal 10 pesanan terbaru</span>
    </div>
    <div class="table-responsive">
        <table class="table table-custom align-middle mb-0">
            <thead>
                <tr><th>Tanggal</th><th>Nomor Pesanan</th><th>Rincian Barang</th><th class="text-end">Total</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse($pesanans as $pesanan)
                    <tr>
                        <td>{{ $pesanan->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $pesanan->nomor }}</td>
                        <td>
                            @forelse($pesanan->details as $detail)
                                <div>{{ $detail->nama_snapshot }} &middot; {{ rtrim(rtrim(number_format((float) $detail->qty, 2, '.', ''), '0'), '.') }} {{ $detail->satuan_snapshot }}</div>
                            @empty
                                <span class="text-muted">Rincian barang tidak tersedia.</span>
                            @endforelse
                        </td>
                        <td class="text-end fw-semibold">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge-soft {{ $pesanan->status === 'completed' ? 'success' : ($pesanan->status === 'cancelled' || $pesanan->status === 'expired' ? 'danger' : 'warning') }}">
                                {{ ucfirst(str_replace('_', ' ', $pesanan->status)) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada pesanan online.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
