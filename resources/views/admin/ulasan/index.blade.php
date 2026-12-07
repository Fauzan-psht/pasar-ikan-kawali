@extends('layouts.dashboard')

@section('title', 'Ulasan')
@section('page_title', 'Moderasi Ulasan Pembeli')

@section('content')
<div class="panel">
    <div class="table-responsive">
        <table class="table table-custom align-middle w-100" id="reviewsTable">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Nama Pembeli</th>
                    <th>Foto</th>
                    <th>Rating</th>
                    <th>Komentar</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ratings as $r)
                <tr>
                    <td>{{ $r->created_at->format('d/m/Y H:i') }}</td>
                    <td class="fw-bold">{{ $r->nama }}</td>
                    <td>
                        @if($r->foto)
                            <img src="{{ asset('storage/'.$r->foto) }}" alt="Foto ulasan {{ $r->nama }}" class="review-admin-photo">
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="text-warning fw-bold">
                        {{ $r->rating }} <i class="bi bi-star-fill"></i>
                    </td>
                    <td>
                        <span class="text-muted" style="font-size: 0.9rem;">
                            {{ $r->komentar ?? '- Tidak ada komentar -' }}
                        </span>
                    </td>
                    <td>
                        @if($r->status === 'approved') 
                            <span class="badge-soft success">Disetujui</span>
                        @elseif($r->status === 'rejected') 
                            <span class="badge-soft danger">Ditolak</span>
                        @else 
                            <span class="badge-soft warning">Pending</span> 
                        @endif
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#detailUlasan{{ $r->id }}" title="Detail ulasan"><i class="bi bi-eye"></i></button>
                        <!-- Form Ubah Status -->
                        <form action="{{ route('admin.ulasan.status', $r->id) }}" method="POST" class="d-inline">
                            @csrf @method('PUT')
                            <select name="status" class="form-select form-select-sm d-inline-block w-auto border-secondary" onchange="this.form.submit()">
                                <option value="pending" {{ $r->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ $r->status == 'approved' ? 'selected' : '' }}>Setujui</option>
                                <option value="rejected" {{ $r->status == 'rejected' ? 'selected' : '' }}>Tolak</option>
                            </select>
                        </form>

                        <!-- Form Hapus -->
                        <form action="{{ route('admin.ulasan.destroy', $r->id) }}" method="POST" class="d-inline" data-confirm="Hapus ulasan dari {{ $r->nama }} ini?">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger ms-1" title="Hapus Permanen">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-5">
                        <i class="bi bi-chat-square-text fs-1 d-block mb-2"></i>
                        Belum ada ulasan dari pembeli.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal diletakkan di luar tabel agar Bootstrap dapat mengelola backdrop dan tombol tutup dengan benar. --}}
@foreach($ratings as $r)
<div class="modal fade" id="detailUlasan{{ $r->id }}" tabindex="-1" aria-labelledby="detailUlasanLabel{{ $r->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailUlasanLabel{{ $r->id }}"><i class="bi bi-chat-square-text me-2 text-primary"></i>Detail Ulasan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <dl class="row mb-0">
                    <dt class="col-4">Nama</dt><dd class="col-8">{{ $r->nama }}</dd>
                    <dt class="col-4">Telepon</dt><dd class="col-8">{{ $r->telepon ?: '-' }}</dd>
                    <dt class="col-4">Foto</dt><dd class="col-8">@if($r->foto)<img src="{{ asset('storage/'.$r->foto) }}" alt="Foto ulasan {{ $r->nama }}" class="review-admin-detail-photo">@else - @endif</dd>
                    <dt class="col-4">Produk</dt><dd class="col-8">{{ $r->produk->nama ?? '-' }}</dd>
                    <dt class="col-4">Rating</dt><dd class="col-8 text-warning">{{ $r->rating }} <i class="bi bi-star-fill"></i></dd>
                    <dt class="col-4">Komentar</dt><dd class="col-8">{{ $r->komentar ?: '-' }}</dd>
                    <dt class="col-4">Dikirim</dt><dd class="col-8">{{ $r->created_at->format('d/m/Y H:i') }}</dd>
                </dl>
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
document.addEventListener('DOMContentLoaded', () => new window.DataTable('#reviewsTable', {
    pageLength: 10, lengthMenu: [10, 25, 50, 100], order: [[1, 'desc']],
    language: { search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data', info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data' }
}));
</script>
@endpush
