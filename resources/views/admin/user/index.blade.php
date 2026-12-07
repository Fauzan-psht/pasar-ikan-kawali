@extends('layouts.dashboard')

@section('title', 'Manajemen User')
@section('page_title', 'Manajemen User (Admin & Kasir)')

@section('content')
<div class="panel">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="panel-title m-0"><i class="bi bi-people text-primary"></i> Daftar User</div>
        <button type="button" class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#createUserModal">
            <i class="bi bi-person-plus me-1"></i> Tambah User Baru
        </button>
    </div>
            <div class="table-responsive">
                <table class="table table-custom align-middle w-100" id="usersTable">
                    <thead>
                        <tr><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th class="text-center">Aksi</th></tr>
                    </thead>
                    <tbody>
                        @foreach($users as $u)
                        <tr>
                            <td>{{ $u->name }}</td>
                            <td>{{ $u->email }}</td>
                            <td>
                                @if($u->role === 'admin') <span class="badge-soft danger">Admin</span>
                                @else <span class="badge-soft info">Kasir</span> @endif
                            </td>
                            <td>
                                @if($u->is_active) <span class="badge-soft success">Aktif</span>
                                @else <span class="badge-soft secondary">Nonaktif</span> @endif
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editUser{{ $u->id }}" aria-label="Edit {{ $u->name }}"><i class="bi bi-pencil"></i></button>
                                @if($u->id !== auth()->id())
                                <form action="{{ route('admin.user.destroy', $u->id) }}" method="POST" class="d-inline" data-confirm="Hapus user ini?" data-confirm-button="Ya, Hapus!">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
    </div>
</div>

@foreach($users as $u)
@php($isEditingThisUser = old('_form_type') === 'edit_'.$u->id)
<div class="modal fade" id="editUser{{ $u->id }}" tabindex="-1" aria-labelledby="editUserModalLabel{{ $u->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <form action="{{ route('admin.user.update', $u->id) }}" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <input type="hidden" name="_form_type" value="edit_{{ $u->id }}">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="editUserModalLabel{{ $u->id }}">
                    <i class="bi bi-pencil-square text-primary me-2"></i>Edit User: {{ $u->name }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="editUserName{{ $u->id }}">Nama</label>
                    <input type="text" id="editUserName{{ $u->id }}" name="name" class="form-control @if($isEditingThisUser) @error('name') is-invalid @enderror @endif" value="{{ $isEditingThisUser ? old('name', $u->name) : $u->name }}" required>
                    @if($isEditingThisUser) @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror @endif
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="editUserEmail{{ $u->id }}">Email <span class="text-danger">*</span></label>
                    <input type="email" id="editUserEmail{{ $u->id }}" name="email" class="form-control @if($isEditingThisUser) @error('email') is-invalid @enderror @endif" value="{{ $isEditingThisUser ? old('email', $u->email) : $u->email }}" required>
                    @if($isEditingThisUser) @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror @endif
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="editUserRole{{ $u->id }}">Role</label>
                    <select id="editUserRole{{ $u->id }}" name="role" class="form-select" required>
                        <option value="kasir" {{ ($isEditingThisUser ? old('role', $u->role) : $u->role) === 'kasir' ? 'selected' : '' }}>Kasir</option>
                        <option value="admin" {{ ($isEditingThisUser ? old('role', $u->role) : $u->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="editUserPassword{{ $u->id }}">Password Baru <span class="text-muted fw-normal">(opsional)</span></label>
                    <input type="password" id="editUserPassword{{ $u->id }}" name="password" class="form-control @if($isEditingThisUser) @error('password') is-invalid @enderror @endif" placeholder="Kosongkan jika tidak diganti" autocomplete="new-password" minlength="6">
                    @if($isEditingThisUser) @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror @endif
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="editUserActive{{ $u->id }}" name="is_active" value="1" {{ ($isEditingThisUser ? old('is_active') : $u->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label" for="editUserActive{{ $u->id }}">Akun Aktif</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-1"></i>Batal
                </button>
                <button type="submit" class="btn btn-primary-custom">
                    <i class="bi bi-save me-1"></i>Update Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endforeach

<div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="createUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('admin.user.store') }}" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="_form_type" value="create">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="createUserModalLabel"><i class="bi bi-person-plus text-primary me-2"></i>Tambah User Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @if(old('_form_type') === 'create') @error('name') is-invalid @enderror @endif" value="{{ old('_form_type') === 'create' ? old('name') : '' }}" required>
                    @if(old('_form_type') === 'create') @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror @endif
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email (Untuk Login) <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control @if(old('_form_type') === 'create') @error('email') is-invalid @enderror @endif" value="{{ old('_form_type') === 'create' ? old('email') : '' }}" required>
                    @if(old('_form_type') === 'create') @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror @endif
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control @if(old('_form_type') === 'create') @error('password') is-invalid @enderror @endif" required minlength="6" autocomplete="new-password">
                    @if(old('_form_type') === 'create') @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror @endif
                </div>
                <div class="mb-1">
                    <label class="form-label fw-semibold">Role <span class="text-danger">*</span></label>
                    <select name="role" class="form-select @if(old('_form_type') === 'create') @error('role') is-invalid @enderror @endif" required>
                        <option value="kasir" {{ (old('_form_type') === 'create' ? old('role', 'kasir') : 'kasir') === 'kasir' ? 'selected' : '' }}>Kasir</option>
                        <option value="admin" {{ old('_form_type') === 'create' && old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                    @if(old('_form_type') === 'create') @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror @endif
                </div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"><i class="bi bi-x-lg me-1"></i>Batal</button><button type="submit" class="btn btn-primary-custom"><i class="bi bi-save me-1"></i>Simpan User</button></div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => new window.DataTable('#usersTable', {
    paging: false, info: false, lengthChange: false, order: [[3, 'asc'], [1, 'asc']],
    language: { search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data', info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data' }
}));
@if($errors->any() && str_starts_with((string) old('_form_type'), 'edit_'))
document.addEventListener('DOMContentLoaded', () => {
    const editUserModal = document.getElementById(@json('editUser'.substr((string) old('_form_type'), 5)));
    if (editUserModal) new bootstrap.Modal(editUserModal).show();
});
@endif
@if($errors->any() && old('_form_type') === 'create')
document.addEventListener('DOMContentLoaded', () => new bootstrap.Modal(document.getElementById('createUserModal')).show());
@endif
</script>
@endpush
