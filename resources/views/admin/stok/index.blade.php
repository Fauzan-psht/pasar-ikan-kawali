@extends('layouts.dashboard')

@section('title', 'Stok Masuk')
@section('page_title', 'Riwayat Stok Masuk')

@section('content')
<div class="panel">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="panel-title m-0">
            <i class="bi bi-boxes text-primary"></i> Riwayat Stok Masuk
        </div>
        <button type="button" class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#createStokModal">
            <i class="bi bi-plus-lg me-1"></i> Catat Stok Masuk
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-custom align-middle w-100" id="stockEntriesTable">
            <thead>
                <tr>
                    <th>No. Penerimaan</th>
                    <th>Tanggal</th>
                    <th>Supplier</th>
                    <th>Admin</th>
                    <th class="text-end">Total Nilai</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stokMasuks as $sm)
                @php($totalNilai = $sm->details->sum('subtotal'))
                <tr>
                    <td><code>{{ $sm->nomor }}</code></td>
                    <td>{{ $sm->tanggal->format('d/m/Y') }}</td>
                    <td class="fw-semibold">{{ $sm->supplier->nama ?? '-' }}</td>
                    <td>{{ $sm->user->name ?? '-' }}</td>
                    <td class="text-end fw-bold text-primary">Rp {{ number_format($totalNilai, 0, ',', '.') }}</td>
                    <td><span class="badge-soft success">{{ strtoupper($sm->status) }}</span></td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-primary-custom" data-bs-toggle="modal" data-bs-target="#detailStokModal{{ $sm->id }}">
                            <i class="bi bi-eye me-1"></i> Detail
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Belum ada data stok masuk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Mengambang: Form Penerimaan Barang (Stok Masuk) -->
<div class="modal fade" id="createStokModal" tabindex="-1" aria-labelledby="createStokModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <form action="{{ route('admin.stok.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="createStokModalLabel">
                    <i class="bi bi-box-arrow-in-down text-primary me-2"></i> Form Penerimaan Barang (Stok Masuk)
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body bg-light">
                <p class="small text-muted mb-3">
                    Kolom bertanda <span class="text-danger fw-bold">*</span> wajib diisi. Subtotal dan total otomatis dihitung saat Qty atau Harga Modal diisi.
                </p>
                @include('admin.stok._form_fields', ['inModal' => true])
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"><i class="bi bi-x-lg me-1"></i>Batal</button>
                <button type="submit" class="btn btn-primary-custom px-4">
                    <i class="bi bi-save me-1"></i> Simpan & Posting Stok
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Mengambang: Detail Stok Masuk -->
@foreach($stokMasuks as $sm)
@php($detailGrandTotal = $sm->details->sum('subtotal'))
<div class="modal fade" id="detailStokModal{{ $sm->id }}" tabindex="-1" aria-labelledby="detailStokModalLabel{{ $sm->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="detailStokModalLabel{{ $sm->id }}">
                    <i class="bi bi-receipt text-primary me-2"></i> Detail Penerimaan #{{ $sm->nomor }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="p-3 rounded-3 bg-light border mb-3">
                    <div class="row g-2">
                        <div class="col-md-4"><span class="text-muted small d-block">No. Penerimaan</span><strong>{{ $sm->nomor }}</strong></div>
                        <div class="col-md-4"><span class="text-muted small d-block">Tanggal</span><strong>{{ $sm->tanggal->format('d M Y') }}</strong></div>
                        <div class="col-md-4"><span class="text-muted small d-block">Supplier</span><strong>{{ $sm->supplier->nama ?? '-' }}</strong></div>
                        <div class="col-md-4 mt-2"><span class="text-muted small d-block">Admin</span><strong>{{ $sm->user->name ?? '-' }}</strong></div>
                        <div class="col-md-8 mt-2"><span class="text-muted small d-block">Catatan</span><strong>{{ $sm->catatan ?: '-' }}</strong></div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-custom align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Qty</th>
                                <th>Harga Modal</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sm->details as $d)
                            <tr>
                                <td>{{ $d->produk->nama ?? 'Produk Dihapus' }}</td>
                                <td>{{ rtrim(rtrim(number_format($d->qty, 2, '.', ''), '0'), '.') }} {{ $d->produk->satuan ?? '' }}</td>
                                <td>Rp {{ number_format($d->harga_modal, 0, ',', '.') }}</td>
                                <td class="text-end fw-bold">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">TOTAL PENERIMAAN:</th>
                                <th class="text-end text-primary fs-6">Rp {{ number_format($detailGrandTotal, 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <a href="{{ route('admin.stok.print', $sm) }}" target="_blank" class="btn btn-primary-custom"><i class="bi bi-printer me-1"></i> Cetak Bukti</a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        new window.DataTable('#stockEntriesTable', {
            pageLength: 10, lengthMenu: [10, 25, 50, 100], order: [[2, 'desc']],
            language: { search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data', info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data' }
        });
        @if($errors->any() || session('error'))
            const modalEl = document.getElementById('createStokModal');
            if (modalEl) new bootstrap.Modal(modalEl).show();
        @endif
    });
</script>
@endpush
