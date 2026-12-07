@extends('layouts.dashboard')

@section('title', 'Semua Transaksi')
@section('page_title', 'Semua Transaksi (POS & Online)')

@section('content')
<div class="panel">
    <div class="table-responsive">
        <table class="table table-custom align-middle w-100" id="transactionsTable" data-no-row-number="true" data-row-number="true">
            <thead>
                <tr>
                    <th class="row-number-heading text-center">No.</th>
                    <th>No. Transaksi</th>
                    <th>Waktu</th>
                    <th>Kanal / Kasir</th>
                    <th>Pelanggan</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<div class="modal fade" id="voidModal" tabindex="-1" aria-labelledby="voidModalTitle" aria-hidden="true">
    <div class="modal-dialog">
        <form id="voidForm" method="POST" class="modal-content text-start">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title text-danger" id="voidModalTitle">Batalkan Transaksi (Void)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin membatalkan transaksi <strong id="voidTransactionNumber"></strong>? Stok produk akan dikembalikan secara otomatis.</p>
                <div class="mb-3">
                    <label for="voidReason" class="form-label fw-semibold">Alasan Pembatalan <span class="text-danger">*</span></label>
                    <input type="text" name="void_reason" id="voidReason" class="form-control" required maxlength="255" placeholder="Contoh: Salah input qty">
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-danger">Ya, Batalkan</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="transactionDetailModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable"><div class="modal-content"><div class="modal-header"><h5 class="modal-title"><i class="bi bi-receipt me-2 text-primary"></i>Detail Transaksi</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body" id="transactionDetailBody"><div class="text-center py-4"><span class="spinner-border"></span></div></div><div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"><i class="bi bi-x-lg me-1"></i>Tutup</button></div></div></div></div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const escapeHtml = value => String(value ?? '').replace(/[&<>"']/g, character => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;',
    })[character]);

    new window.DataTable('#transactionsTable', {
        processing: true,
        serverSide: true,
        deferRender: true,
        ajax: @js(route('admin.transaksi.index')),
        searchDelay: 0,
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
        order: [[2, 'desc'], [9, 'desc']],
        columns: [
            {
                data: null,
                className: 'row-number text-center',
                name: 'transaksis.id',
                orderable: false,
                searchable: false,
                render: (_value, _type, _row, meta) => {
                    // DataTables dapat mengosongkan _iDisplayStart pada kondisi tertentu.
                    // Pastikan nilai nomor tetap angka, bukan NaN.
                    const rowIndex = Number.isFinite(Number(meta?.row)) ? Number(meta.row) : 0;
                    const pageStart = Number.isFinite(Number(meta?.settings?._iDisplayStart))
                        ? Number(meta.settings._iDisplayStart)
                        : 0;

                    return rowIndex + pageStart + 1;
                },
            },
            {
                data: 'nomor',
                name: 'transaksis.nomor',
                render: (nomor, type) => type === 'display' ? escapeHtml(nomor) : nomor,
            },
            {
                data: 'created_at',
                name: 'transaksis.created_at',
                render: (tanggal, type) => {
                    if (type !== 'display') {
                        return tanggal;
                    }

                    return new Intl.DateTimeFormat('id-ID', {
                        dateStyle: 'short',
                        timeStyle: 'short',
                        timeZone: @js(config('app.display_timezone')),
                    }).format(new Date(tanggal));
                },
            },
            {
                data: 'kanal',
                name: 'transaksis.kanal',
                render: (kanal, type, row) => {
                    if (type !== 'display') {
                        return kanal;
                    }

                    const isPos = kanal === 'pos';
                    const label = isPos ? 'POS' : 'Online';
                    const kasir = isPos && row.user_name ? ` ${escapeHtml(row.user_name)}` : '';
                    const badge = isPos ? 'info' : 'success';

                    return `<span class="badge-soft ${badge}">${label}</span>${kasir}`;
                },
            },
            { data: 'user_name', name: 'users.name', visible: false },
            {
                data: 'pelanggan_name',
                name: 'pelanggans.nama',
                render: (nama, type) => type === 'display' ? escapeHtml(nama || 'Guest') : nama,
            },
            {
                data: 'total',
                name: 'transaksis.total',
                render: (total, type) => type === 'display'
                    ? `Rp ${new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(Number(total))}`
                    : total,
            },
            {
                data: 'status',
                name: 'transaksis.status',
                render: (status, type) => {
                    if (type !== 'display') {
                        return status;
                    }

                    const badges = {
                        paid: 'success',
                        void: 'danger',
                        pending: 'warning',
                        refunded: 'warning',
                    };

                    return `<span class="badge-soft ${badges[status] || 'info'}">${escapeHtml(status)}</span>`;
                },
            },
            { data: 'actions', name: 'actions', orderable: false, searchable: false },
            { data: 'id', name: 'transaksis.id', visible: false, searchable: false },
        ],
        language: {
            processing: 'Memuat data...',
            search: 'Cari:',
            searchPlaceholder: 'Cari transaksi...',
            lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_–_END_ dari _TOTAL_ transaksi',
            infoEmpty: 'Belum ada transaksi',
            zeroRecords: 'Transaksi tidak ditemukan',
            emptyTable: 'Belum ada transaksi.',
            paginate: { previous: '‹', next: '›' },
        },
    });

    document.getElementById('voidModal').addEventListener('show.bs.modal', event => {
        const trigger = event.relatedTarget;
        const form = document.getElementById('voidForm');

        form.action = trigger.dataset.action;
        document.getElementById('voidTransactionNumber').textContent = trigger.dataset.nomor;
        document.getElementById('voidReason').value = '';
    });

    document.getElementById('transactionDetailModal').addEventListener('show.bs.modal', async event => {
        const body = document.getElementById('transactionDetailBody');
        body.innerHTML = '<div class="text-center py-4"><span class="spinner-border"></span></div>';
        try {
            const response = await fetch(event.relatedTarget.dataset.detailUrl, { headers: { Accept: 'application/json' } });
            const trx = await response.json();
            const money = value => 'Rp ' + new Intl.NumberFormat('id-ID').format(Number(value || 0));
            body.innerHTML = `<div class="row g-3"><div class="col-md-6"><strong>No. transaksi</strong><div>${escapeHtml(trx.nomor)}</div></div><div class="col-md-6"><strong>Kasir</strong><div>${escapeHtml(trx.user?.name || '-')}</div></div><div class="col-md-6"><strong>Pelanggan</strong><div>${escapeHtml(trx.pelanggan?.nama || 'Guest')}</div></div><div class="col-md-6"><strong>Status</strong><div>${escapeHtml(trx.status)}</div></div><div class="col-12"><strong>Catatan</strong><div>${escapeHtml(trx.catatan || '-')}</div></div><div class="col-12"><div class="table-responsive"><table class="table table-sm"><thead><tr><th>Produk</th><th>Qty</th><th>Harga</th><th>Subtotal</th></tr></thead><tbody>${(trx.details || []).map(item => `<tr><td>${escapeHtml(item.nama_snapshot)}</td><td>${item.qty} ${escapeHtml(item.satuan_snapshot)}</td><td>${money(item.harga_snapshot)}</td><td>${money(item.subtotal)}</td></tr>`).join('')}</tbody><tfoot><tr><th colspan="3" class="text-end">Total</th><th>${money(trx.total)}</th></tr></tfoot></table></div></div></div>`;
        } catch (error) { body.innerHTML = '<div class="alert alert-danger">Detail transaksi gagal dimuat.</div>'; }
    });
});
</script>
@endpush
