@extends('layouts.dashboard')

@section('title', 'Manajemen User')
@section('page_title', 'Manajemen User (Admin & Kasir)')

@section('content')
<div class="row">
    <div class="col-lg-4">
        <div class="panel">
            <div class="panel-title"><i class="bi bi-person-plus text-primary"></i> Tambah User Baru</div>
            <form action="{{ route('admin.user.store') }}" method="POST">
                @csrf
                <input type="hidden" name="_form_type" value="create">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" value="{{ old('_form_type') === 'create' ? old('name') : '' }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email (Untuk Login)</label>
                    <input type="email" name="email" class="form-control" value="{{ old('_form_type') === 'create' ? old('email') : '' }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control" required minlength="6" autocomplete="new-password">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Role</label>
                    <select name="role" class="form-select" required>
                        <option value="kasir" {{ old('_form_type') === 'create' && old('role', 'kasir') === 'kasir' ? 'selected' : '' }}>Kasir</option>
                        <option value="admin" {{ old('_form_type') === 'create' && old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary-custom w-100">Simpan User</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="panel">
            <div class="panel-title"><i class="bi bi-people text-primary"></i> Daftar User</div>
            <div class="table-responsive">
                <table class="table table-custom align-middle">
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
                                <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editUser{{ $u->id }}" aria-label="Edit {{ $u->name }}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                @if($u->id !== auth()->id())
                                <form action="{{ route('admin.user.destroy', $u->id) }}" method="POST" class="d-inline" data-confirm="Hapus user ini?" data-confirm-button="Ya, Hapus!">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" aria-label="Hapus {{ $u->name }}"><i class="bi bi-trash"></i></button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $users->links() }}</div>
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
                <h5 class="modal-title" id="editUserModalLabel{{ $u->id }}">Edit User: {{ $u->name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label" for="editUserName{{ $u->id }}">Nama</label>
                    <input type="text" id="editUserName{{ $u->id }}" name="name" class="form-control @if($isEditingThisUser) @error('name') is-invalid @enderror @endif" value="{{ $isEditingThisUser ? old('name', $u->name) : $u->name }}" required>
                    @if($isEditingThisUser) @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror @endif
                </div>
                <div class="mb-3">
                    <label class="form-label" for="editUserEmail{{ $u->id }}">Email</label>
                    <input type="email" id="editUserEmail{{ $u->id }}" name="email" class="form-control @if($isEditingThisUser) @error('email') is-invalid @enderror @endif" value="{{ $isEditingThisUser ? old('email', $u->email) : $u->email }}" required>
                    @if($isEditingThisUser) @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror @endif
                </div>
                <div class="mb-3">
                    <label class="form-label" for="editUserRole{{ $u->id }}">Role</label>
                    <select id="editUserRole{{ $u->id }}" name="role" class="form-select" required>
                        <option value="kasir" {{ ($isEditingThisUser ? old('role', $u->role) : $u->role) === 'kasir' ? 'selected' : '' }}>Kasir</option>
                        <option value="admin" {{ ($isEditingThisUser ? old('role', $u->role) : $u->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="editUserPassword{{ $u->id }}">Password Baru <span class="text-muted">(opsional)</span></label>
                    <input type="password" id="editUserPassword{{ $u->id }}" name="password" class="form-control @if($isEditingThisUser) @error('password') is-invalid @enderror @endif" placeholder="Kosongkan jika tidak diganti" autocomplete="new-password">
                    @if($isEditingThisUser) @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror @endif
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="editUserActive{{ $u->id }}" name="is_active" value="1" {{ ($isEditingThisUser ? old('is_active') : $u->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label" for="editUserActive{{ $u->id }}">Akun Aktif</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary-custom">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endforeach
@endsection

@push('scripts')
@php($formType = (string) old('_form_type', ''))
@if($errors->any() && str_starts_with($formType, 'edit_'))
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const modal = document.getElementById(@json('editUser'.substr($formType, 5)));
        if (modal) {
            bootstrap.Modal.getOrCreateInstance(modal).show();
        }
    });
</script>
@endif
@endpush
