@extends('layouts.dashboard')

@section('title', 'Transaksi Saya')
@section('page_title', 'Riwayat Transaksi Saya')

@section('content')
<div class="panel">
    <div class="table-responsive">
        <table class="table table-custom align-middle w-100" id="cashierTransactionsTable" data-no-row-number="true" data-row-number="true">
            <thead>
                <tr>
                    <th class="row-number-heading text-center">No.</th>
                    <th>Nomor Transaksi</th>
                    <th>Waktu</th>
                    <th class="text-end">Diskon</th>
                    <th class="text-end">Total Belanja</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $t)
                <tr>
                    <td class="row-number text-center">{{ $loop->iteration }}</td>
                    <td>
                        <a href="{{ route('kasir.transaksi.show', $t->id) }}" class="transaction-number-link" aria-label="Lihat detail transaksi {{ $t->nomor }}" title="Lihat detail transaksi {{ $t->nomor }}">
                            <code class="transaction-number-code">{{ $t->nomor }}</code>
                        </a>
                    </td>
                    <td class="text-nowrap">{{ $t->created_at->copy()->setTimezone(config('app.display_timezone'))->format('d M Y, H:i') }}</td>
                    <td class="text-end text-warning fw-semibold">
                        @php($diskon = $t->details->sum(fn ($d) => max(0, (float) $d->harga_asli_snapshot - (float) $d->harga_snapshot) * (float) $d->qty))
                        {{ $diskon > 0 ? '- Rp ' . number_format($diskon, 0, ',', '.') : '-' }}
                    </td>
                    <td class="fw-bold text-primary text-end">Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                    <td>
                        @if($t->status === 'paid')<span class="badge-soft success">Sukses</span>
                        @elseif($t->status === 'void')<span class="badge-soft danger">Dibatalkan</span>
                        @else<span class="badge-soft warning">{{ $t->status }}</span>@endif
                    </td>
                    <td class="text-center">
                        <div class="d-inline-flex flex-wrap justify-content-center gap-1">
                            <a href="{{ route('kasir.transaksi.show', $t->id) }}" class="btn btn-sm btn-outline-primary" title="Detail Transaksi">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                            <a href="{{ route('kasir.pos.struk', $t->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Cetak Ulang Struk">
                                <i class="bi bi-printer"></i> Struk
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Belum ada transaksi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => new window.DataTable('#cashierTransactionsTable', {
    pageLength: 10,
    lengthMenu: [10, 25, 50, 100],
    autoWidth: false,
    columnDefs: [
        { targets: 0, width: '4.5%', orderable: false, searchable: false },
        { targets: 1, width: '21%' },
        { targets: 2, width: '16%' },
        { targets: 3, width: '15%' },
        { targets: 4, width: '15%' },
        { targets: 5, width: '12%' },
        { targets: 6, width: '16.5%', orderable: false, searchable: false },
    ],
    order: [[2, 'desc']],
    drawCallback: function () {
        const api = this.api();
        const pageInfo = api.page.info();

        api.rows({ page: 'current' }).nodes().each((row, rowIndex) => {
            row.querySelector('.row-number')?.replaceChildren(String(pageInfo.start + rowIndex + 1));
        });
    },
    language: { search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data', info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data' }
}));
</script>
@endpush
