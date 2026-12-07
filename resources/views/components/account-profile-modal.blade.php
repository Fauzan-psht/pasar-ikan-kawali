<div class="modal fade" id="accountProfileModal" tabindex="-1" aria-labelledby="accountProfileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('account.update') }}" method="POST" enctype="multipart/form-data" class="modal-content" autocomplete="off">
            @csrf
            @method('PUT')
            <input type="hidden" name="_form_type" value="account_profile">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="accountProfileModalLabel">
                    <i class="bi bi-person-circle text-primary me-2"></i>Edit Profil Akun
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="profilePhoto" class="form-label fw-semibold">Foto Profil</label>
                    <div class="d-flex align-items-center gap-3">
                        @if(auth()->user()->profile_photo_path)
                            <img id="profilePhotoPreview" src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}" class="rounded-circle" style="width: 84px; height: 84px; object-fit: cover;" alt="Preview foto profil">
                        @else
                            <div id="profilePhotoFallback" class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                            <img id="profilePhotoPreview" class="rounded-circle d-none" style="width: 84px; height: 84px; object-fit: cover;" alt="Preview foto profil">
                        @endif
                        <div class="flex-grow-1">
                            <input type="file" name="profile_photo" id="profilePhoto" class="form-control @if(old('_form_type') === 'account_profile') @error('profile_photo', 'accountProfile') is-invalid @enderror @endif" accept="image/jpeg,image/png,image/webp">
                            <small class="text-muted d-block mt-1">JPG, PNG, atau WEBP, maksimal 2 MB.</small>
                            @if(old('_form_type') === 'account_profile') @error('profile_photo', 'accountProfile') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror @endif
                        </div>
                    </div>
                </div>
                <div>
                    <label for="accountProfileName" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="accountProfileName" class="form-control @if(old('_form_type') === 'account_profile') @error('name', 'accountProfile') is-invalid @enderror @endif" value="{{ old('_form_type') === 'account_profile' ? old('name', auth()->user()->name) : auth()->user()->name }}" required>
                    @if(old('_form_type') === 'account_profile') @error('name', 'accountProfile') <div class="invalid-feedback">{{ $message }}</div> @enderror @endif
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

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const photoInput = document.getElementById('profilePhoto');
        const photoPreview = document.getElementById('profilePhotoPreview');
        const photoFallback = document.getElementById('profilePhotoFallback');

        photoInput?.addEventListener('change', function () {
            const file = this.files?.[0];
            if (!file || !file.type.startsWith('image/')) {
                return;
            }

            const reader = new FileReader();
            reader.onload = event => {
                photoPreview.src = event.target.result;
                photoPreview.classList.remove('d-none');
                photoFallback?.classList.add('d-none');
            };
            reader.readAsDataURL(file);
        });
    });
</script>

@if($errors->hasBag('accountProfile') && $errors->getBag('accountProfile')->any() && old('_form_type') === 'account_profile')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const modal = document.getElementById('accountProfileModal');
        if (modal) {
            bootstrap.Modal.getOrCreateInstance(modal).show();
        }
    });
</script>
@endif
