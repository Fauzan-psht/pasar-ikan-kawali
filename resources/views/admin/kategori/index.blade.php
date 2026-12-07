@extends('layouts.dashboard')

@section('title', 'Kategori')
@section('page_title', 'Kelola Kategori Ikan')

@section('content')
<div class="panel">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="panel-title m-0">
            <i class="bi bi-list-ul text-primary"></i> Daftar Kategori
        </div>
        <button type="button" class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#createKategoriModal">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-custom align-middle w-100" id="categoriesTable">
            <thead>
                <tr>
                    <th class="text-center row-number-heading">No.</th>
                    <th>Nama Kategori</th>
                    <th>Tipe</th>
                    <th>Deskripsi</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategoris as $k)
                <tr>
                    <td class="text-center row-number">{{ $loop->iteration }}</td>
                    <td>
                        <button type="button" class="category-name-edit" data-bs-toggle="modal" data-bs-target="#editModal{{ $k->id }}" title="Edit {{ $k->nama }}">
                            {{ $k->nama }}
                        </button>
                    </td>
                    <td>
                        @if($k->tipe === 'konsumsi')
                            <span class="badge-soft info">Konsumsi</span>
                        @else
                            <span class="badge-soft success">Benih</span>
                        @endif
                    </td>
                    <td>{{ Str::limit($k->deskripsi, 50) ?: '-' }}</td>
                    <td>
                        @if($k->status)
                            <span class="badge-soft success">Aktif</span>
                        @else
                            <span class="badge-soft danger">Nonaktif</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#detailKategori{{ $k->id }}" title="Detail"><i class="bi bi-eye"></i></button>
                        <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal{{ $k->id }}" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form action="{{ route('admin.kategori.destroy', $k->id) }}" method="POST" class="d-inline" data-confirm="Hapus kategori {{ $k->nama }}?" data-confirm-button="Ya, Hapus!">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Belum ada kategori.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Mengambang: Tambah Kategori -->
<div class="modal fade" id="createKategoriModal" tabindex="-1" aria-labelledby="createKategoriModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('admin.kategori.store') }}" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="_form_type" value="create">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="createKategoriModalLabel">
                    <i class="bi bi-plus-circle text-primary me-2"></i> Tambah Kategori Ikan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted mb-3">
                    Kolom bertanda <span class="text-danger fw-bold">*</span> wajib diisi.
                </p>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="createKategoriNama">
                        Nama Kategori <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="createKategoriNama" name="nama" class="form-control @if(old('_form_type') === 'create') @error('nama') is-invalid @enderror @endif" value="{{ old('_form_type') === 'create' ? old('nama') : '' }}" required placeholder="Contoh: Ikan Lele">
                    @if(old('_form_type') === 'create')
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    @endif
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="createKategoriTipe">
                        Tipe <span class="text-danger">*</span>
                    </label>
                    <select id="createKategoriTipe" name="tipe" class="form-select js-select2 @if(old('_form_type') === 'create') @error('tipe') is-invalid @enderror @endif" required>
                        <option value="konsumsi" {{ (old('_form_type') === 'create' && old('tipe') === 'konsumsi') ? 'selected' : '' }}>Ikan Konsumsi (per kg)</option>
                        <option value="benih" {{ (old('_form_type') === 'create' && old('tipe') === 'benih') ? 'selected' : '' }}>Benih Ikan (per ekor)</option>
                    </select>
                    @if(old('_form_type') === 'create')
                        @error('tipe')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    @endif
                </div>
                <div class="mb-1">
                    <label class="form-label fw-semibold" for="createKategoriDeskripsi">Deskripsi (opsional)</label>
                    <textarea id="createKategoriDeskripsi" name="deskripsi" class="form-control" rows="3" placeholder="Tambahkan deskripsi kategori...">{{ old('_form_type') === 'create' ? old('deskripsi') : '' }}</textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"><i class="bi bi-x-lg me-1"></i>Batal</button>
                <button type="submit" class="btn btn-primary-custom">
                    <i class="bi bi-save me-1"></i> Simpan Kategori
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Mengambang: Edit Kategori -->
@foreach($kategoris as $k)
<div class="modal fade" id="detailKategori{{ $k->id }}" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header"><h5 class="modal-title"><i class="bi bi-tags me-2 text-primary"></i>Detail Kategori</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><dl class="row mb-0"><dt class="col-4">Nama</dt><dd class="col-8">{{ $k->nama }}</dd><dt class="col-4">Tipe</dt><dd class="col-8">{{ ucfirst($k->tipe) }}</dd><dt class="col-4">Deskripsi</dt><dd class="col-8">{{ $k->deskripsi ?: '-' }}</dd><dt class="col-4">Status</dt><dd class="col-8">{{ $k->status ? 'Aktif' : 'Nonaktif' }}</dd></dl></div><div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"><i class="bi bi-x-lg me-1"></i>Tutup</button></div></div></div></div>
<div class="modal fade" id="editModal{{ $k->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $k->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('admin.kategori.update', $k->id) }}" method="POST" class="modal-content">
            @csrf @method('PUT')
            <input type="hidden" name="_form_type" value="edit_{{ $k->id }}">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="editModalLabel{{ $k->id }}">
                    <i class="bi bi-pencil-square text-primary me-2"></i> Edit Kategori Ikan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted mb-3">
                    Kolom bertanda <span class="text-danger fw-bold">*</span> wajib diisi.
                </p>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="editKategoriNama{{ $k->id }}">
                        Nama Kategori <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="editKategoriNama{{ $k->id }}" name="nama" class="form-control @if(old('_form_type') === 'edit_' . $k->id) @error('nama') is-invalid @enderror @endif" value="{{ old('_form_type') === 'edit_' . $k->id ? old('nama') : $k->nama }}" required>
                    @if(old('_form_type') === 'edit_' . $k->id)
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    @endif
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="editKategoriTipe{{ $k->id }}">
                        Tipe <span class="text-danger">*</span>
                    </label>
                    @php($selectedTipe = old('_form_type') === 'edit_' . $k->id ? old('tipe', $k->tipe) : $k->tipe)
                    <select id="editKategoriTipe{{ $k->id }}" name="tipe" class="form-select js-select2" required>
                        <option value="konsumsi" {{ $selectedTipe === 'konsumsi' ? 'selected' : '' }}>Ikan Konsumsi (per kg)</option>
                        <option value="benih" {{ $selectedTipe === 'benih' ? 'selected' : '' }}>Benih Ikan (per ekor)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="editKategoriDeskripsi{{ $k->id }}">Deskripsi (opsional)</label>
                    <textarea id="editKategoriDeskripsi{{ $k->id }}" name="deskripsi" class="form-control" rows="3">{{ old('_form_type') === 'edit_' . $k->id ? old('deskripsi') : $k->deskripsi }}</textarea>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="editKategoriStatus{{ $k->id }}" name="status" value="1" {{ (old('_form_type') === 'edit_' . $k->id ? old('status') : $k->status) ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold" for="editKategoriStatus{{ $k->id }}">Aktif</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"><i class="bi bi-x-lg me-1"></i>Batal</button>
                <button type="submit" class="btn btn-primary-custom">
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
        new window.DataTable('#categoriesTable', {
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            order: [[1, 'asc']],
            columnDefs: [{ targets: 0, orderable: false, searchable: false }],
            drawCallback: function () {
                const api = this.api();
                const pageInfo = api.page.info();

                api.rows({ page: 'current' }).nodes().each(function (row, rowIndex) {
                    $(row).find('td.row-number').text(pageInfo.start + rowIndex + 1);
                });
            },
            language: { search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data', info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data', emptyTable: 'Belum ada kategori.' }
        });
        const failedFormType = @json(old('_form_type'));
        if (failedFormType === 'create') {
            const modalEl = document.getElementById('createKategoriModal');
            if (modalEl) new bootstrap.Modal(modalEl).show();
        } else if (failedFormType && failedFormType.startsWith('edit_')) {
            const id = failedFormType.replace('edit_', '');
            const modalEl = document.getElementById('editModal' + id);
            if (modalEl) new bootstrap.Modal(modalEl).show();
        }
    });
</script>
@endpush
