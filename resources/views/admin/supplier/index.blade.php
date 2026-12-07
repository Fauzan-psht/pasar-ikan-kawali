@extends('layouts.dashboard')

@section('title', 'Supplier')
@section('page_title', 'Kelola Supplier')

@section('content')
<div class="panel">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="panel-title m-0">
            <i class="bi bi-list-ul text-primary"></i> Daftar Supplier
        </div>
        <button type="button" class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#createSupplierModal">
            <i class="bi bi-plus-lg me-1"></i> Tambah Supplier
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-custom align-middle" id="suppliersTable">
            <thead>
                <tr>
                    <th>Nama Supplier</th>
                    <th>Telepon</th>
                    <th>Alamat</th>
                    <th>Stok Masuk</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($suppliers as $s)
                <tr>
                    <td class="fw-bold">{{ $s->nama }}</td>
                    <td>{{ $s->telepon ?: '-' }}</td>
                    <td>{{ Str::limit($s->alamat, 40) ?: '-' }}</td>
                    <td><span class="badge-soft info">{{ rtrim(rtrim(number_format($s->stok_masuk_details_sum_qty ?? 0, 2, '.', ''), '0'), '.') }}</span></td>
                    <td>
                        @if($s->status)
                            <span class="badge-soft success">Aktif</span>
                        @else
                            <span class="badge-soft danger">Nonaktif</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#detailSupplier{{ $s->id }}" title="Detail"><i class="bi bi-eye"></i></button>
                        <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal{{ $s->id }}" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form action="{{ route('admin.supplier.destroy', $s->id) }}" method="POST" class="d-inline" data-confirm="Hapus supplier {{ $s->nama }}?" data-confirm-button="Ya, Hapus!">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Belum ada supplier.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Mengambang: Tambah Supplier -->
<div class="modal fade" id="createSupplierModal" tabindex="-1" aria-labelledby="createSupplierModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('admin.supplier.store') }}" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="_form_type" value="create">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="createSupplierModalLabel">
                    <i class="bi bi-truck text-primary me-2"></i> Tambah Supplier
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted mb-3">
                    Kolom bertanda <span class="text-danger fw-bold">*</span> wajib diisi.
                </p>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="createNama">
                        Nama Supplier <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="createNama" name="nama" class="form-control @if(old('_form_type') === 'create') @error('nama') is-invalid @enderror @endif" value="{{ old('_form_type') === 'create' ? old('nama') : '' }}" placeholder="Masukkan nama supplier" required>
                    @if(old('_form_type') === 'create')
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    @endif
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="createTelepon">
                        Nomor Telepon <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="createTelepon" name="telepon" class="form-control @if(old('_form_type') === 'create') @error('telepon') is-invalid @enderror @endif" value="{{ old('_form_type') === 'create' ? old('telepon') : '' }}" inputmode="numeric" maxlength="13" pattern="[0-9]{1,13}" data-digits-only autocomplete="tel" placeholder="Contoh: 081234567890" required>
                    <small class="text-muted">Hanya angka, maksimal 13 digit.</small>
                    @if(old('_form_type') === 'create')
                        @error('telepon')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    @endif
                </div>
                <div class="mb-1">
                    <label class="form-label fw-semibold" for="createAlamat">Alamat</label>
                    <textarea id="createAlamat" name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat supplier (opsional)">{{ old('_form_type') === 'create' ? old('alamat') : '' }}</textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"><i class="bi bi-x-lg me-1"></i>Batal</button>
                <button type="submit" class="btn btn-primary-custom">
                    <i class="bi bi-save me-1"></i> Simpan Supplier
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Mengambang: Edit Supplier -->
@foreach($suppliers as $s)
<div class="modal fade" id="detailSupplier{{ $s->id }}" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable"><div class="modal-content"><div class="modal-header"><h5 class="modal-title"><i class="bi bi-truck me-2 text-primary"></i>Detail Supplier</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><dl class="row mb-3"><dt class="col-5">Nama</dt><dd class="col-7">{{ $s->nama }}</dd><dt class="col-5">Telepon</dt><dd class="col-7">{{ $s->telepon ?: '-' }}</dd><dt class="col-5">Alamat</dt><dd class="col-7">{{ $s->alamat ?: '-' }}</dd><dt class="col-5">Total stok masuk</dt><dd class="col-7">{{ rtrim(rtrim(number_format($s->stok_masuk_details_sum_qty ?? 0, 2, '.', ''), '0'), '.') }}</dd></dl><h6>Riwayat barang masuk</h6><div class="table-responsive"><table class="table table-sm"><thead><tr><th>Tanggal</th><th>Produk</th><th>Qty</th><th>Subtotal</th></tr></thead><tbody>@forelse($s->stokMasukDetails as $detail)<tr><td>{{ optional($detail->stokMasuk?->tanggal)->format('d/m/Y') ?: '-' }}</td><td>{{ $detail->produk->nama ?? 'Produk Dihapus' }}</td><td>{{ $detail->qty }} {{ $detail->produk->satuan ?? '' }}</td><td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td></tr>@empty<tr><td colspan="4" class="text-center text-muted">Belum ada stok masuk.</td></tr>@endforelse</tbody></table></div></div><div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"><i class="bi bi-x-lg me-1"></i>Tutup</button></div></div></div></div>
<div class="modal fade" id="editModal{{ $s->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $s->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('admin.supplier.update', $s->id) }}" method="POST" class="modal-content">
            @csrf @method('PUT')
            <input type="hidden" name="_form_type" value="edit_{{ $s->id }}">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="editModalLabel{{ $s->id }}">
                    <i class="bi bi-pencil-square text-primary me-2"></i> Edit Supplier
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted mb-3">
                    Kolom bertanda <span class="text-danger fw-bold">*</span> wajib diisi.
                </p>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="editNama{{ $s->id }}">
                        Nama Supplier <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="editNama{{ $s->id }}" name="nama" class="form-control @if(old('_form_type') === 'edit_' . $s->id) @error('nama') is-invalid @enderror @endif" value="{{ old('_form_type') === 'edit_' . $s->id ? old('nama') : $s->nama }}" required>
                    @if(old('_form_type') === 'edit_' . $s->id)
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    @endif
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="editTelepon{{ $s->id }}">
                        Nomor Telepon <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="editTelepon{{ $s->id }}" name="telepon" class="form-control @if(old('_form_type') === 'edit_' . $s->id) @error('telepon') is-invalid @enderror @endif" value="{{ old('_form_type') === 'edit_' . $s->id ? old('telepon') : $s->telepon }}" inputmode="numeric" maxlength="13" pattern="[0-9]{1,13}" data-digits-only autocomplete="tel" placeholder="Contoh: 081234567890" required>
                    <small class="text-muted">Hanya angka, maksimal 13 digit.</small>
                    @if(old('_form_type') === 'edit_' . $s->id)
                        @error('telepon')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    @endif
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="editAlamat{{ $s->id }}">Alamat</label>
                    <textarea id="editAlamat{{ $s->id }}" name="alamat" class="form-control" rows="3">{{ old('_form_type') === 'edit_' . $s->id ? old('alamat') : $s->alamat }}</textarea>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="editStatus{{ $s->id }}" name="status" value="1" {{ (old('_form_type') === 'edit_' . $s->id ? old('status') : $s->status) ? 'checked' : '' }}>
                    <label class="form-check-label" for="editStatus{{ $s->id }}">Aktif</label>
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
        if (window.DataTable) new window.DataTable('#suppliersTable', { pageLength: 10, lengthMenu: [10, 25, 50, 100], language: { search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data', info: 'Menampilkan _START_–_END_ dari _TOTAL_ supplier', paginate: { previous: '‹', next: '›' } } });
    });
    document.addEventListener('DOMContentLoaded', function() {
        const failedFormType = @json(old('_form_type'));
        if (failedFormType === 'create') {
            const modalEl = document.getElementById('createSupplierModal');
            if (modalEl) new bootstrap.Modal(modalEl).show();
        } else if (failedFormType && failedFormType.startsWith('edit_')) {
            const id = failedFormType.replace('edit_', '');
            const modalEl = document.getElementById('editModal' + id);
            if (modalEl) new bootstrap.Modal(modalEl).show();
        }
    });
</script>
@endpush
