@extends('layouts.dashboard')

@section('title', 'Pelanggan')
@section('page_title', 'Data Semua Pelanggan')

@section('content')
<div class="panel">
    <div class="table-responsive">
        <table class="table table-custom align-middle w-100" id="adminCustomersTable">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Kontak</th>
                    <th>Alamat</th>
                    <th>Total Belanja (POS)</th>
                    <th>Total Order (Online)</th>
                    <th>Terdaftar</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pelanggans as $p)
                <tr>
                    <td class="fw-bold">{{ $p->nama }}</td>
                    <td>{{ $p->telepon ?? '-' }}<br><small class="text-muted">{{ $p->email ?? '' }}</small></td>
                    <td>{{ Str::limit($p->alamat, 40) ?? '-' }}</td>
                    <td>
                        <span class="fw-semibold">Rp {{ number_format($p->total_belanja_pos ?? 0, 0, ',', '.') }}</span>
                        <span class="badge-soft info d-block mt-1">{{ $p->transaksis_count }} Kali</span>
                    </td>
                    <td>
                        <span class="fw-semibold">Rp {{ number_format($p->total_order_online ?? 0, 0, ',', '.') }}</span>
                        <span class="badge-soft success d-block mt-1">{{ $p->pesanans_count }} Kali</span>
                    </td>
                    <td>{{ $p->created_at->format('d/m/Y') }}</td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#detailPelanggan{{ $p->id }}" title="Detail pelanggan">
                            <i class="bi bi-eye"></i> Detail
                        </button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pelanggan terdaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@foreach($pelanggans as $p)
<div class="modal fade" id="detailPelanggan{{ $p->id }}" tabindex="-1" aria-labelledby="detailPelangganLabel{{ $p->id }}" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailPelangganLabel{{ $p->id }}">
                    <i class="bi bi-person-lines-fill text-primary me-2"></i>Detail Pelanggan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <div class="panel h-100">
                            <div class="panel-title"><i class="bi bi-person text-primary"></i> Informasi Pelanggan</div>
                            <dl class="row mb-0">
                                <dt class="col-4">Nama</dt>
                                <dd class="col-8">{{ $p->nama }}</dd>
                                <dt class="col-4">Telepon</dt>
                                <dd class="col-8">{{ $p->telepon ?: '-' }}</dd>
                                <dt class="col-4">Email</dt>
                                <dd class="col-8">{{ $p->email ?: '-' }}</dd>
                                <dt class="col-4">Alamat</dt>
                                <dd class="col-8">{{ $p->alamat ?: '-' }}</dd>
                                <dt class="col-4">Terdaftar</dt>
                                <dd class="col-8">{{ $p->created_at->format('d/m/Y H:i') }}</dd>
                            </dl>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="panel h-100">
                            <div class="panel-title"><i class="bi bi-cash-stack text-primary"></i> Ringkasan Belanja</div>
                            <div class="d-flex justify-content-between border-bottom py-2">
                                <span>Total belanja POS</span>
                                <strong>Rp {{ number_format($p->total_belanja_pos ?? 0, 0, ',', '.') }}</strong>
                            </div>
                            <div class="d-flex justify-content-between border-bottom py-2">
                                <span>Jumlah transaksi POS</span>
                                <strong>{{ $p->transaksis_count }} kali</strong>
                            </div>
                            <div class="d-flex justify-content-between border-bottom py-2">
                                <span>Total pesanan online</span>
                                <strong>Rp {{ number_format($p->total_order_online ?? 0, 0, ',', '.') }}</strong>
                            </div>
                            <div class="d-flex justify-content-between py-2">
                                <span>Jumlah pesanan online</span>
                                <strong>{{ $p->pesanans_count }} kali</strong>
                            </div>
                        </div>
                    </div>
                </div>

                <ul class="nav nav-tabs mb-3" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#posDetail{{ $p->id }}" type="button" role="tab">Riwayat POS</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#onlineDetail{{ $p->id }}" type="button" role="tab">Pesanan Online</button>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="posDetail{{ $p->id }}" role="tabpanel">
                        @forelse($p->transaksis as $transaksi)
                            <div class="border rounded p-3 mb-3">
                                <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
                                    <strong>{{ $transaksi->nomor }}</strong>
                                    <span>{{ $transaksi->created_at->format('d/m/Y H:i') }}</span>
                                </div>
                                <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
                                    <span class="badge-soft {{ $transaksi->status === 'paid' ? 'success' : 'info' }}">{{ strtoupper($transaksi->status) }}</span>
                                    <strong>Rp {{ number_format($transaksi->total, 0, ',', '.') }}</strong>
                                </div>
                                @if($transaksi->details->isNotEmpty())
                                    <div class="table-responsive">
                                        <table class="table table-sm mb-0">
                                            <thead><tr><th>Produk</th><th class="text-end">Qty</th><th class="text-end">Subtotal</th></tr></thead>
                                            <tbody>
                                            @foreach($transaksi->details as $detail)
                                                <tr>
                                                    <td>{{ $detail->nama_snapshot ?: ($detail->produk->nama ?? 'Produk') }}</td>
                                                    <td class="text-end">{{ rtrim(rtrim(number_format($detail->qty, 2, '.', ''), '0'), '.') }} {{ $detail->satuan_snapshot ?: '' }}</td>
                                                    <td class="text-end">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <small class="text-muted">Tidak ada detail produk.</small>
                                @endif
                            </div>
                        @empty
                            <div class="text-center text-muted py-3">Belum ada transaksi POS.</div>
                        @endforelse
                    </div>
                    <div class="tab-pane fade" id="onlineDetail{{ $p->id }}" role="tabpanel">
                        @forelse($p->pesanans as $pesanan)
                            <div class="border rounded p-3 mb-3">
                                <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
                                    <strong>{{ $pesanan->nomor }}</strong>
                                    <span>{{ $pesanan->created_at->format('d/m/Y H:i') }}</span>
                                </div>
                                <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
                                    <span class="badge-soft success">{{ strtoupper($pesanan->status) }}</span>
                                    <strong>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</strong>
                                </div>
                                @if($pesanan->details->isNotEmpty())
                                    <div class="table-responsive">
                                        <table class="table table-sm mb-0">
                                            <thead><tr><th>Produk</th><th class="text-end">Qty</th><th class="text-end">Subtotal</th></tr></thead>
                                            <tbody>
                                            @foreach($pesanan->details as $detail)
                                                <tr>
                                                    <td>{{ $detail->nama_snapshot ?: ($detail->produk->nama ?? 'Produk') }}</td>
                                                    <td class="text-end">{{ rtrim(rtrim(number_format($detail->qty, 2, '.', ''), '0'), '.') }} {{ $detail->satuan_snapshot ?: '' }}</td>
                                                    <td class="text-end">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <small class="text-muted">Tidak ada detail produk.</small>
                                @endif
                            </div>
                        @empty
                            <div class="text-center text-muted py-3">Belum ada pesanan online.</div>
                        @endforelse
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"><i class="bi bi-x-lg me-1"></i>Tutup</button>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => new window.DataTable('#adminCustomersTable', {
    pageLength: 10, lengthMenu: [10, 25, 50, 100], order: [[5, 'desc']],
    language: { search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data', info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data' }
}));
</script>
@endpush
