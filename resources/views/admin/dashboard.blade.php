@extends('layouts.dashboard')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Admin')

@section('content')

<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-cash-coin"></i></div>
            <div class="stat-value">Rp {{ number_format($omzetHariIni, 0, ',', '.') }}</div>
            <div class="stat-label">Omzet Hari Ini</div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon teal"><i class="bi bi-graph-up-arrow"></i></div>
            <div class="stat-value">Rp {{ number_format($omzetBulanIni, 0, ',', '.') }}</div>
            <div class="stat-label">Omzet Bulan Ini</div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon gold"><i class="bi bi-shop"></i></div>
            <div class="stat-value">Kasir</div>
            <div class="stat-label">Pembelian dilakukan langsung di pasar</div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon red"><i class="bi bi-exclamation-triangle"></i></div>
            <div class="stat-value">{{ $stokMenipis }}</div>
            <div class="stat-label">Produk Stok Menipis</div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card text-center">
            <div class="stat-value">{{ $totalProduk }}</div>
            <div class="stat-label">Produk Aktif</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card text-center">
            <div class="stat-value">{{ $totalKategori }}</div>
            <div class="stat-label">Kategori Ikan</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card text-center">
            <div class="stat-value">{{ $totalUser }}</div>
            <div class="stat-label">User Aktif</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="panel">
            <div class="panel-title"><i class="bi bi-receipt text-primary"></i> Transaksi Terbaru</div>
            <div class="table-responsive">
                <table class="table table-custom align-middle">
                    <thead>
                        <tr><th>Nomor</th><th>Kasir</th><th>Total</th><th>Status</th><th>Waktu</th></tr>
                    </thead>
                    <tbody>
                        @forelse($transaksiTerbaru as $t)
                        <tr>
                            <td><code style="font-size:0.8rem;">{{ $t->nomor }}</code></td>
                            <td>{{ $t->user->name ?? '-' }}</td>
                            <td>Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                            <td>
                                @if($t->status === 'paid')<span class="badge-soft success">Paid</span>
                                @elseif($t->status === 'void')<span class="badge-soft danger">Void</span>
                                @else<span class="badge-soft info">{{ $t->status }}</span>@endif
                            </td>
                            <td style="font-size:0.82rem;">{{ $t->created_at->diffForHumans() }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada transaksi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="panel h-100">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                <div class="panel-title mb-0"><i class="bi bi-bag-check text-primary"></i> Pesanan Online Terbaru</div>
                <a href="{{ route('admin.pesanan.index') }}" class="small">Lihat semua</a>
            </div>
            @forelse($pesananTerbaru as $pesanan)
                <div class="d-flex align-items-start justify-content-between gap-2 py-3 border-bottom">
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ $pesanan->guest_name ?: 'Pelanggan' }}</div>
                        <small class="text-muted">{{ $pesanan->nomor }} · {{ $pesanan->created_at->diffForHumans() }}</small>
                        @if($pesanan->details->isNotEmpty())
                            <div class="small mt-2">
                                @foreach($pesanan->details as $detail)
                                    <div><i class="bi bi-fish text-primary me-1"></i>{{ $detail->nama_snapshot }} · {{ $detail->qty }} {{ $detail->satuan_snapshot }}</div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <div class="text-end text-nowrap">
                        <div class="small fw-semibold mb-1">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</div>
                        <span class="badge-soft {{ in_array($pesanan->status, ['pending_whatsapp', 'pending_payment'], true) ? 'warning' : 'info' }}">{{ strtoupper(str_replace('_', ' ', $pesanan->status)) }}</span>
                        <a href="{{ route('admin.pesanan.show', $pesanan) }}" class="btn btn-sm btn-outline-primary d-block mt-2">Detail</a>
                    </div>
                </div>
            @empty
                <p class="small text-muted mb-0">Belum ada pesanan online.</p>
            @endforelse
        </div>
    </div>
</div>

@endsection
