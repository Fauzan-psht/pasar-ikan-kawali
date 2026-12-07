@extends('layouts.dashboard')

@section('title', 'Pelanggan')
@section('page_title', 'Kelola Pelanggan')

@section('content')
<div class="panel">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="panel-title m-0"><i class="bi bi-people text-primary"></i> Daftar Pelanggan</div>
        <button type="button" class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#createPelangganModal">
            <i class="bi bi-person-plus me-1"></i> Tambah Pelanggan
        </button>
    </div>
    <div class="table-responsive">
        <table class="table table-custom align-middle w-100" id="cashierCustomersTable">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Telepon</th>
                    <th>Alamat</th>
                    <th>Frekuensi Belanja</th>
                    <th>Terdaftar</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pelanggans as $p)
                <tr>
                    <td class="fw-bold">{{ $p->nama }}</td>
                    <td>{{ $p->telepon ?? '-' }}</td>
                    <td>{{ Str::limit($p->alamat, 30) ?? '-' }}</td>
                    <td>
                        <strong>{{ $p->belanja_pos_count + $p->belanja_online_count }} Kali</strong>
                        <div class="d-flex flex-wrap gap-1 mt-1">
                            <span class="badge-soft info">POS: {{ $p->belanja_pos_count }}</span>
                            <span class="badge-soft success">Online: {{ $p->belanja_online_count }}</span>
                        </div>
                    </td>
                    <td style="font-size: 0.85rem;">{{ $p->created_at->format('d/m/Y') }}</td>
                    <td class="text-center">
                        <a href="{{ route('kasir.pelanggan.show', $p) }}" class="btn btn-sm btn-info text-white">
                            <i class="bi bi-eye"></i> Detail
                        </a>
                        <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal{{ $p->id }}"><i class="bi bi-pencil"></i> Edit</button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada pelanggan terdaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="createPelangganModal" tabindex="-1" aria-labelledby="createPelangganModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('kasir.pelanggan.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="createPelangganModalLabel"><i class="bi bi-person-plus text-primary me-2"></i>Tambah Pelanggan Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nomor Telepon / WA</label>
                    <input type="text" name="telepon" class="form-control">
                </div>
                <div class="mb-0">
                    <label class="form-label fw-semibold">Alamat (Opsional)</label>
                    <textarea name="alamat" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"><i class="bi bi-x-lg me-1"></i>Batal</button>
                <button type="submit" class="btn btn-primary-custom"><i class="bi bi-save me-1"></i>Simpan Pelanggan</button>
            </div>
        </form>
    </div>
</div>

@foreach($pelanggans as $p)
<div class="modal fade" id="editModal{{ $p->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $p->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('kasir.pelanggan.update', $p->id) }}" method="POST" class="modal-content">
            @csrf @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="editModalLabel{{ $p->id }}">Edit Pelanggan: {{ $p->nama }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body text-start">
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control" value="{{ $p->nama }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Telepon</label>
                    <input type="text" name="telepon" class="form-control" value="{{ $p->telepon }}">
                </div>
                <div class="mb-0">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2">{{ $p->alamat }}</textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"><i class="bi bi-x-lg me-1"></i>Batal</button>
                <button type="submit" class="btn btn-primary-custom">Update Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endforeach
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => new window.DataTable('#cashierCustomersTable', {
    pageLength: 10, lengthMenu: [10, 25, 50, 100], order: [[4, 'desc']],
    language: { search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data', info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data' }
}));
</script>
@endpush
