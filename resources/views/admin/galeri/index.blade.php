@extends('layouts.dashboard')

@section('title', 'Galeri Pasar')
@section('page_title', 'Kelola Galeri Pasar')

@section('content')
<div class="panel">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="panel-title m-0"><i class="bi bi-images text-primary"></i> Galeri Tentang Pasar Ikan</div>
        <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#createGaleriModal">
            <i class="bi bi-plus-lg me-1"></i> Tambah Foto
        </button>
    </div>

    <div class="row g-4">
        @forelse($galeris as $galeri)
        <div class="col-md-6 col-xl-4">
            <div class="card h-100 border-0 shadow-sm overflow-hidden">
                <img src="{{ asset('storage/'.$galeri->gambar) }}" alt="{{ $galeri->judul }}" style="height:190px;width:100%;object-fit:cover;">
                <div class="card-body">
                    <div class="d-flex justify-content-between gap-2">
                        <h5 class="card-title mb-1">{{ $galeri->judul }}</h5>
                        <span class="badge-soft {{ $galeri->status ? 'success' : 'danger' }}">{{ $galeri->status ? 'Tampil' : 'Disembunyikan' }}</span>
                    </div>
                    <p class="text-muted small mb-3">{{ $galeri->deskripsi ?: 'Tanpa deskripsi.' }}</p>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#detailGaleri{{ $galeri->id }}" title="Detail galeri"><i class="bi bi-eye"></i> Detail</button>
                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editGaleri{{ $galeri->id }}"><i class="bi bi-pencil"></i> Edit</button>
                        <form action="{{ route('admin.galeri.destroy', $galeri) }}" method="POST" data-confirm="Hapus foto {{ $galeri->judul }}?" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center text-muted py-5">Belum ada foto galeri.</div>
        @endforelse
    </div>
</div>

<div class="modal fade" id="createGaleriModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header"><h5 class="modal-title">Tambah Foto Galeri</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Judul <span class="text-danger">*</span></label><input name="judul" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="deskripsi" class="form-control" rows="3"></textarea></div>
                <div class="row align-items-end">
                    <div class="col-md-8 mb-3"><label class="form-label">Foto <span class="text-danger">*</span></label><input type="file" name="gambar" id="gambarBaru" class="form-control gallery-image-input" accept="image/*" required></div>
                    <div class="col-md-4 mb-3"><div class="gallery-preview-box"><span class="gallery-preview-empty" id="gambarBaruEmpty">Preview foto</span><img id="gambarBaruPreview" class="gallery-preview-image d-none" alt="Preview foto baru"></div></div>
                </div>
                <div class="mb-3"><label class="form-label">Urutan</label><input type="number" name="urutan" class="form-control" min="0" value="0"></div>
                <div class="form-check"><input type="checkbox" name="status" value="1" class="form-check-input" id="newStatus" checked><label class="form-check-label" for="newStatus">Tampilkan di halaman umum</label></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"><i class="bi bi-x-lg me-1"></i>Batal</button><button class="btn btn-primary-custom"><i class="bi bi-save me-1"></i>Simpan</button></div>
        </form>
    </div>
</div>

@foreach($galeris as $galeri)
<div class="modal fade" id="detailGaleri{{ $galeri->id }}" tabindex="-1" aria-labelledby="detailGaleriLabel{{ $galeri->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailGaleriLabel{{ $galeri->id }}"><i class="bi bi-images text-primary me-2"></i>Detail Galeri</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <img src="{{ asset('storage/'.$galeri->gambar) }}" alt="{{ $galeri->judul }}" class="w-100 rounded-3 mb-3" style="max-height:360px;object-fit:cover;">
                <dl class="row mb-0">
                    <dt class="col-sm-3">Judul</dt><dd class="col-sm-9">{{ $galeri->judul }}</dd>
                    <dt class="col-sm-3">Deskripsi</dt><dd class="col-sm-9">{{ $galeri->deskripsi ?: '-' }}</dd>
                    <dt class="col-sm-3">Urutan</dt><dd class="col-sm-9">{{ $galeri->urutan }}</dd>
                    <dt class="col-sm-3">Status</dt><dd class="col-sm-9">{{ $galeri->status ? 'Tampil di halaman umum' : 'Disembunyikan' }}</dd>
                    <dt class="col-sm-3">Dibuat</dt><dd class="col-sm-9">{{ $galeri->created_at?->format('d/m/Y H:i') ?: '-' }}</dd>
                    <dt class="col-sm-3">Diperbarui</dt><dd class="col-sm-9">{{ $galeri->updated_at?->format('d/m/Y H:i') ?: '-' }}</dd>
                </dl>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"><i class="bi bi-x-lg me-1"></i>Tutup</button></div>
        </div>
    </div>
</div>
<div class="modal fade" id="editGaleri{{ $galeri->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form action="{{ route('admin.galeri.update', $galeri) }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf @method('PUT')
            <div class="modal-header"><h5 class="modal-title">Edit {{ $galeri->judul }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Judul <span class="text-danger">*</span></label><input name="judul" class="form-control" value="{{ $galeri->judul }}" required></div>
                <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="deskripsi" class="form-control" rows="3">{{ $galeri->deskripsi }}</textarea></div>
                <div class="row align-items-end">
                    <div class="col-md-8 mb-3"><label class="form-label">Ganti Foto</label><input type="file" name="gambar" id="gambarEdit{{ $galeri->id }}" class="form-control gallery-image-input" accept="image/*"><small class="text-muted">Kosongkan jika foto tidak diganti.</small></div>
                    <div class="col-md-4 mb-3"><div class="gallery-preview-box"><img id="gambarEdit{{ $galeri->id }}Preview" class="gallery-preview-image" src="{{ asset('storage/'.$galeri->gambar) }}" alt="Preview {{ $galeri->judul }}"></div></div>
                </div>
                <div class="row"><div class="col-md-6 mb-3"><label class="form-label">Urutan</label><input type="number" name="urutan" class="form-control" min="0" value="{{ $galeri->urutan }}"></div><div class="col-md-6 mb-3 d-flex align-items-end"><div class="form-check mb-2"><input type="checkbox" name="status" value="1" class="form-check-input" id="status{{ $galeri->id }}" {{ $galeri->status ? 'checked' : '' }}><label class="form-check-label" for="status{{ $galeri->id }}">Tampilkan di halaman umum</label></div></div></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"><i class="bi bi-x-lg me-1"></i>Batal</button><button class="btn btn-primary-custom"><i class="bi bi-save me-1"></i>Update Perubahan</button></div>
        </form>
    </div>
</div>
@endforeach
@endsection

@push('styles')
<style>
    .gallery-preview-box {
        width: 100%;
        height: 86px;
        border: 1px dashed #cbd5e1;
        border-radius: 8px;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    .gallery-preview-image { width: 100%; height: 100%; object-fit: cover; }
    .gallery-preview-empty { color: #64748b; font-size: .8rem; }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.gallery-image-input').forEach(function (input) {
            input.addEventListener('change', function () {
                const previewId = input.id + 'Preview';
                const preview = document.getElementById(previewId);
                const empty = document.getElementById(input.id + 'Empty');
                const file = input.files && input.files[0];

                if (!preview || !file) return;

                preview.src = URL.createObjectURL(file);
                preview.classList.remove('d-none');
                if (empty) empty.classList.add('d-none');
            });
        });
    });
</script>
@endpush
