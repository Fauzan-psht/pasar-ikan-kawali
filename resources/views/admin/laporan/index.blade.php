@extends('layouts.dashboard')

@section('title', 'Laporan')
@section('page_title', 'Laporan Penjualan')

@section('content')
<div class="panel mb-3">
    <form action="{{ route('admin.laporan.index') }}" method="GET" class="row align-items-end g-2">
        <div class="col-md-4">
            <label class="form-label fw-semibold">Dari Tanggal</label>
            <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">Sampai Tanggal</label>
            <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
        </div>
        <div class="col-md-4">
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary-custom w-100"><i class="bi bi-funnel me-1"></i>Filter Laporan</button>
                <a href="{{ route('admin.laporan.excel', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-success w-100">
                    <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
                </a>
                <button type="button" class="btn btn-outline-dark w-100" onclick="window.print()"><i class="bi bi-printer me-1"></i>Cetak</button>
            </div>
        </div>
    </form>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4 col-xl-2">
        <div class="stat-card">
            <div class="stat-icon teal"><i class="bi bi-cash-stack"></i></div>
            <div class="stat-value">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</div>
            <div class="stat-label">Total Omzet (Paid)</div>
        </div>
    </div>
    <div class="col-md-4 col-xl-2">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-receipt"></i></div>
            <div class="stat-value">{{ number_format($totalTransaksi, 0, ',', '.') }} Kali</div>
            <div class="stat-label">Jumlah Transaksi</div>
        </div>
    </div>
    <div class="col-md-4 col-xl-2"><div class="stat-card"><div class="stat-icon gold"><i class="bi bi-percent"></i></div><div class="stat-value">Rp {{ number_format($totalDiskon, 0, ',', '.') }}</div><div class="stat-label">Total Diskon</div><small class="text-muted">Potongan dari harga normal</small></div></div>
    <div class="col-md-4 col-xl-2"><div class="stat-card"><div class="stat-icon red"><i class="bi bi-box-arrow-down"></i></div><div class="stat-value">Rp {{ number_format($totalHpp, 0, ',', '.') }}</div><div class="stat-label">Total HPP</div><small class="text-muted">Modal barang terjual</small></div></div>
    <div class="col-md-4 col-xl-2"><div class="stat-card"><div class="stat-icon teal"><i class="bi bi-graph-up-arrow"></i></div><div class="stat-value">Rp {{ number_format($labaKotor, 0, ',', '.') }}</div><div class="stat-label">Laba Kotor</div><small class="text-muted">Omzet - HPP</small></div></div>
    <div class="col-md-4 col-xl-2"><div class="stat-card"><div class="stat-icon blue"><i class="bi bi-wallet2"></i></div><div class="stat-value">Rp {{ number_format($labaBersih, 0, ',', '.') }}</div><div class="stat-label">Laba Bersih</div><small class="text-muted">Laba kotor - biaya</small></div></div>
</div>

<div class="panel mb-3 profit-breakdown">
    <div class="panel-title mb-3"><i class="bi bi-calculator text-primary"></i> Rincian Keuntungan</div>
    <div class="row g-3">
        <div class="col-md-3"><div class="profit-item"><span>Omzet</span><strong>Rp {{ number_format($totalOmzet, 0, ',', '.') }}</strong></div></div>
        <div class="col-md-3"><div class="profit-item"><span>(-) Diskon</span><strong class="text-warning">Rp {{ number_format($totalDiskon, 0, ',', '.') }}</strong></div></div>
        <div class="col-md-3"><div class="profit-item"><span>(-) HPP / Modal</span><strong class="text-danger">Rp {{ number_format($totalHpp, 0, ',', '.') }}</strong></div></div>
        <div class="col-md-3"><div class="profit-item highlight"><span>Laba Kotor</span><strong class="text-success">Rp {{ number_format($labaKotor, 0, ',', '.') }}</strong><small>Omzet - HPP</small></div></div>
        <div class="col-md-3"><div class="profit-item"><span>(-) Biaya Operasional</span><strong>Rp {{ number_format($totalBiayaOperasional, 0, ',', '.') }}</strong><small>Belum dicatat</small></div></div>
        <div class="col-md-3"><div class="profit-item highlight"><span>Laba Bersih</span><strong class="text-primary">Rp {{ number_format($labaBersih, 0, ',', '.') }}</strong><small>Laba kotor - biaya</small></div></div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-xl-6">
        <div class="panel h-100">
            <div class="d-flex justify-content-between align-items-center mb-3"><div class="panel-title m-0"><i class="bi bi-graph-up text-primary"></i> Tren Omzet & Laba</div><span class="text-muted small">Grafik garis</span></div>
            <div class="report-chart"><canvas id="profitTrendChart"></canvas></div>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="panel h-100">
            <div class="d-flex justify-content-between align-items-center mb-3"><div class="panel-title m-0"><i class="bi bi-graph-down text-warning"></i> Tren Diskon & HPP</div><span class="text-muted small">Grafik garis</span></div>
            <div class="report-chart"><canvas id="costTrendChart"></canvas></div>
        </div>
    </div>
</div>

<div class="panel mb-3">
    <div class="d-flex justify-content-between align-items-center mb-3"><div class="panel-title m-0"><i class="bi bi-bar-chart-fill text-success"></i> Perbandingan Penjualan Harian</div><span class="text-muted small">Grafik batang omzet dan laba kotor</span></div>
    <div class="report-chart report-chart-large"><canvas id="dailyBarChart"></canvas></div>
</div>

<div class="panel">
    <div class="panel-title"><i class="bi bi-trophy text-warning"></i> 10 Produk Terlaris (Berdasarkan Qty)</div>
    <div class="table-responsive">
        <table class="table table-custom">
            <thead>
                <tr><th>Peringkat</th><th>Nama Produk</th><th>Total Terjual</th><th>Pendapatan</th><th>Diskon</th><th>HPP</th><th>Laba Kotor</th></tr>
            </thead>
            <tbody>
                @forelse($produkTerlaris as $index => $item)
                <tr>
                    <td><strong>#{{ $index + 1 }}</strong></td>
                    <td>{{ $item->nama_snapshot }}</td>
                    <td class="fw-bold">{{ $item->total_qty }}</td>
                    <td class="text-primary fw-bold">Rp {{ number_format($item->total_pendapatan, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($item->total_diskon, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($item->total_hpp, 0, ',', '.') }}</td>
                    <td class="text-success fw-bold">Rp {{ number_format($item->laba_kotor, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada penjualan pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="panel mt-3">
    <div class="panel-title"><i class="bi bi-calendar3 text-primary"></i> Rincian Harian</div>
    <div class="table-responsive"><table class="table table-custom" id="dailyReportTable"><thead><tr><th>Tanggal</th><th>Transaksi</th><th>Total Item</th><th>Omzet</th><th>Diskon</th><th>HPP</th><th>Laba Kotor</th></tr></thead><tbody>@forelse($grafik as $hari)<tr><td>{{ \Carbon\Carbon::parse($hari->tanggal)->format('d/m/Y') }}</td><td>{{ $hari->jumlah_transaksi }}</td><td>{{ rtrim(rtrim(number_format($hari->total_item, 2, ',', '.'), '0'), ',') }}</td><td>Rp {{ number_format($hari->omzet, 0, ',', '.') }}</td><td>Rp {{ number_format($hari->diskon, 0, ',', '.') }}</td><td>Rp {{ number_format($hari->hpp, 0, ',', '.') }}</td><td class="text-success fw-bold">Rp {{ number_format($hari->laba_kotor, 0, ',', '.') }}</td></tr>@empty<tr><td colspan="7" class="text-center text-muted">Belum ada data harian.</td></tr>@endforelse</tbody></table></div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (typeof Chart === 'undefined') return;
    const data = @js($grafik);
    const labels = data.map(row => row.tanggal);
    const money = value => 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
    const common = { responsive: true, maintainAspectRatio: false, interaction: { mode: 'index', intersect: false }, plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 16 } }, tooltip: { callbacks: { label: context => `${context.dataset.label}: ${money(context.parsed.y)}` } } }, scales: { y: { beginAtZero: true, ticks: { callback: value => money(value) }, grid: { color: 'rgba(148,163,184,.18)' } }, x: { grid: { display: false } } } };
    const line = (id, datasets) => { const canvas = document.getElementById(id); if (canvas) new Chart(canvas, { type: 'line', data: { labels, datasets }, options: common }); };
    line('profitTrendChart', [
        { label: 'Omzet', data: data.map(row => Number(row.omzet)), borderColor: '#2563EB', backgroundColor: '#2563EB', fill: false, tension: .3, borderWidth: 3, pointRadius: 3 },
        { label: 'Laba Kotor', data: data.map(row => Number(row.laba_kotor)), borderColor: '#16A34A', backgroundColor: '#16A34A', fill: false, tension: .3, borderWidth: 3, pointRadius: 3 }
    ]);
    line('costTrendChart', [
        { label: 'Diskon', data: data.map(row => Number(row.diskon)), borderColor: '#F59E0B', backgroundColor: '#F59E0B', fill: false, tension: .3, borderWidth: 3, pointRadius: 3 },
        { label: 'HPP / Modal', data: data.map(row => Number(row.hpp)), borderColor: '#DC2626', backgroundColor: '#DC2626', fill: false, tension: .3, borderWidth: 3, pointRadius: 3 }
    ]);
    const barCanvas = document.getElementById('dailyBarChart');
    if (barCanvas) new Chart(barCanvas, { type: 'bar', data: { labels, datasets: [
        { label: 'Omzet', data: data.map(row => Number(row.omzet)), backgroundColor: '#2563EB', borderRadius: 6, barPercentage: .55 },
        { type: 'line', label: 'Laba Kotor', data: data.map(row => Number(row.laba_kotor)), borderColor: '#16A34A', backgroundColor: '#16A34A', tension: .3, borderWidth: 3, pointRadius: 4, pointBackgroundColor: '#fff' }
    ] }, options: common });
});
</script>
@endpush

@push('styles')
<style>
.report-chart { height: 290px; position: relative; }
.report-chart-large { height: 340px; }
.profit-item { height: 100%; padding: 1rem; border: 1px solid #e2e8f0; border-radius: 12px; background: #f8fafc; display: flex; flex-direction: column; gap: .25rem; }
.profit-item span { color: #64748b; font-size: .82rem; }
.profit-item strong { font-size: 1.1rem; color: #0f172a; }
.profit-item small { color: #64748b; font-size: .75rem; }
.profit-item.highlight { border-color: #99f6e4; background: #f0fdfa; }
[data-theme="dark"] .profit-item { background: #1e293b; border-color: #334155; }
[data-theme="dark"] .profit-item.highlight { background: #123b3a; border-color: #0f766e; }
[data-theme="dark"] .profit-item strong { color: #f1f5f9; }
@media print {
    .sidebar, .topbar, .panel:first-child, .btn, form, .sidebar-toggle { display: none !important; }
    .main-wrapper { margin-left: 0 !important; }
    .content-area { padding: 0 !important; }
    .panel, .stat-card { box-shadow: none !important; break-inside: avoid; }
    body { background: #fff !important; }
}
</style>
@endpush
