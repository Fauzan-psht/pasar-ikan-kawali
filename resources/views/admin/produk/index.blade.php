@extends('layouts.dashboard')

@section('title', 'Produk')
@section('page_title', 'Kelola Produk Ikan')

@section('content')
<div class="panel">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="panel-title m-0">
            <i class="bi bi-box-seam text-primary"></i> Daftar Produk Ikan
        </div>
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <button type="button" class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#createProdukModal">
                <i class="bi bi-plus-lg me-1"></i> Tambah Produk Baru
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-custom align-middle w-100" id="productsTable">
            <thead>
                <tr>
                    <th class="text-center row-number-heading">No.</th>
                    <th>Foto</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Tipe / Satuan</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($produks as $p)
                <tr>
                    <td class="text-center row-number">{{ $loop->iteration }}</td>
                    <td>
                        @if($p->foto)
                            <img src="{{ asset('storage/'.$p->foto) }}" alt="{{ $p->nama }}" class="product-table-image">
                        @else
                            <div class="product-image-placeholder">
                                <i class="bi bi-image"></i>
                            </div>
                        @endif
                    </td>
                    <td>
                        <button type="button" class="category-name-edit product-name-edit" data-bs-toggle="modal" data-bs-target="#editProdukModal{{ $p->id }}" title="Edit {{ $p->nama }}">
                            {{ $p->nama }}
                        </button>
                        @if($p->deskripsi)
                            <small class="text-muted">{{ Str::limit($p->deskripsi, 40) }}</small>
                        @endif
                    </td>
                    <td>{{ $p->kategori->nama ?? '-' }}</td>
                    <td>
                        <span class="badge-soft {{ $p->tipe_produk === 'konsumsi' ? 'info' : 'success' }}">
                            {{ $p->tipe_produk === 'konsumsi' ? 'Konsumsi' : 'Benih' }}
                        </span>
                        <br><small>/ {{ $p->satuan }}</small>
                    </td>
                    <td>
                        <div class="fw-semibold">Rp {{ number_format($p->harga_jual, 0, ',', '.') }}</div>
                        @if($p->harga_jual_kg)
                            <small class="text-primary">Rp {{ number_format($p->harga_jual_kg, 0, ',', '.') }} / kg</small>
                        @endif
                    </td>
                    <td>
                        <span class="{{ $p->stok <= $p->stok_minimum ? 'text-danger fw-bold' : '' }}">
                            {{ $p->stok_format }} {{ $p->satuan }}
                        </span>
                    </td>
                    <td>
                        @if($p->status)
                            <span class="badge-soft success">Aktif</span>
                        @else
                            <span class="badge-soft danger">Nonaktif</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#detailProdukModal{{ $p->id }}" title="Detail">
                            <i class="bi bi-eye"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editProdukModal{{ $p->id }}" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form action="{{ route('admin.produk.destroy', $p) }}" method="POST" class="d-inline" data-confirm="Yakin ingin menghapus/menonaktifkan produk {{ $p->nama }}?" data-confirm-button="Ya, Hapus!">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" title="Hapus" type="submit">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted py-4">Belum ada produk yang ditambahkan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Mengambang: Tambah Produk Baru -->
<div class="modal fade" id="createProdukModal" tabindex="-1" aria-labelledby="createProdukModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <input type="hidden" name="_form_type" value="create">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="createProdukModalLabel">
                    <i class="bi bi-plus-circle text-primary me-2"></i> Tambah Produk Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body bg-light">
                <p class="small text-muted mb-3">
                    Kolom bertanda <span class="text-danger fw-bold">*</span> wajib diisi.
                </p>
                @include('admin.produk.form', ['produk' => null, 'formType' => 'create'])
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"><i class="bi bi-x-lg me-1"></i>Batal</button>
                <button type="submit" class="btn btn-primary-custom px-4">
                    <i class="bi bi-save me-1"></i> Simpan Produk
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Mengambang: Edit Produk -->
@foreach($produks as $p)
<div class="modal fade" id="detailProdukModal{{ $p->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title"><i class="bi bi-box-seam me-2 text-primary"></i>Detail Produk</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body"><div class="row g-3"><div class="col-md-4 text-center">@if($p->foto)<img src="{{ asset('storage/'.$p->foto) }}" class="img-fluid rounded" style="max-height:220px;object-fit:cover">@else<div class="bg-light rounded p-5"><i class="bi bi-image fs-1 text-muted"></i></div>@endif</div><div class="col-md-8"><h4>{{ $p->nama }}</h4><p class="text-muted">{{ $p->deskripsi ?: 'Tidak ada deskripsi.' }}</p><dl class="row mb-0"><dt class="col-5">Kategori</dt><dd class="col-7">{{ $p->kategori->nama ?? '-' }}</dd><dt class="col-5">Harga Jual</dt><dd class="col-7">Rp {{ number_format($p->harga_jual, 0, ',', '.') }}</dd><dt class="col-5">Stok</dt><dd class="col-7">{{ $p->stok_format }} {{ $p->satuan }}</dd></dl></div></div></div>
            <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"><i class="bi bi-x-lg me-1"></i>Tutup</button></div>
        </div>
    </div>
</div>
<div class="modal fade" id="editProdukModal{{ $p->id }}" tabindex="-1" aria-labelledby="editProdukModalLabel{{ $p->id }}" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <form action="{{ route('admin.produk.update', $p->id) }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf @method('PUT')
            <input type="hidden" name="_form_type" value="edit_{{ $p->id }}">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="editProdukModalLabel{{ $p->id }}">
                    <i class="bi bi-pencil-square text-primary me-2"></i> Edit Produk: {{ $p->nama }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body bg-light">
                <p class="small text-muted mb-3">
                    Kolom bertanda <span class="text-danger fw-bold">*</span> wajib diisi.
                </p>
                @include('admin.produk.form', ['produk' => $p, 'formType' => 'edit_' . $p->id])
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"><i class="bi bi-x-lg me-1"></i>Batal</button>
                <button type="submit" class="btn btn-primary-custom px-4">
                    <i class="bi bi-save me-1"></i> Update Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endforeach
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (window.DataTable && document.querySelector('#productsTable')) {
            const productsTable = new window.DataTable('#productsTable', {
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100],
                autoWidth: false,
                columnDefs: [
                    { targets: 0, width: '42px', orderable: false, searchable: false },
                    { targets: 1, width: '100px' },
                    { targets: 2, width: '190px' },
                    { targets: 3, width: '130px' },
                    { targets: 4, width: '130px' },
                    { targets: 5, width: '125px' },
                    { targets: 6, width: '90px' },
                    { targets: 7, width: '100px' },
                    { targets: 8, width: '120px' },
                ],
                order: [],
                drawCallback: function () {
                    const api = this.api();
                    const pageInfo = api.page.info();

                    api.rows({ page: 'current' }).nodes().each(function (row, rowIndex) {
                        $(row).find('td.row-number').text(pageInfo.start + rowIndex + 1);
                    });
                },
                language: { search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data', info: 'Menampilkan _START_–_END_ dari _TOTAL_ produk', infoEmpty: 'Belum ada produk', zeroRecords: 'Produk tidak ditemukan', paginate: { previous: '‹', next: '›' } }
            });
        }
        document.querySelectorAll('.photo-input').forEach(input => input.addEventListener('change', event => {
            const target = event.currentTarget.closest('.modal-body')?.querySelector(event.currentTarget.dataset.previewTarget);
            const file = event.currentTarget.files?.[0];
            if (!target || !file) return;
            target.src = URL.createObjectURL(file);
            target.classList.remove('d-none');
        }));
        const failedFormType = @json(old('_form_type'));
        if (failedFormType === 'create') {
            const modalEl = document.getElementById('createProdukModal');
            if (modalEl) new bootstrap.Modal(modalEl).show();
        } else if (failedFormType && failedFormType.startsWith('edit_')) {
            const id = failedFormType.replace('edit_', '');
            const modalEl = document.getElementById('editProdukModal' + id);
            if (modalEl) new bootstrap.Modal(modalEl).show();
        }
    });
</script>
@endpush
