@extends('public.layouts.app')

@section('title', 'Ulasan Pelanggan')

@push('styles')
<style>
    .review-required {
        color: var(--bs-danger);
    }

    .review-rating-help {
        display: block;
        margin-top: 0.35rem;
        color: var(--gray-600);
        font-size: 0.8rem;
    }

    .review-photo-picker {
        display: flex;
        align-items: flex-start;
        gap: .75rem;
    }

    .review-photo-picker .form-control {
        min-width: 0;
        flex: 1;
    }

    .review-photo-preview {
        display: none;
        width: 72px;
        height: 52px;
        flex: 0 0 72px;
        object-fit: cover;
        border: 1px solid var(--gray-200);
        border-radius: .55rem;
        background: var(--gray-100);
    }

    .review-photo-preview.is-visible {
        display: block;
    }

    .review-form-trigger {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        border: 0;
        border-radius: 999px;
        padding: .8rem 1.35rem;
        background: linear-gradient(135deg, var(--accent-teal), var(--accent-cyan));
        color: #fff;
        font-weight: 700;
        box-shadow: 0 8px 20px rgba(20, 184, 166, .18);
    }

    .review-form-trigger:hover {
        color: #fff;
        transform: translateY(-2px);
    }

    .review-form-modal {
        position: fixed;
        inset: 0;
        z-index: 1060;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 1rem;
        background: rgba(15, 35, 52, .42);
        backdrop-filter: blur(3px);
    }

    .review-form-modal.is-open { display: flex; }

    .review-form-dialog {
        width: min(760px, 100%);
        max-height: min(88vh, 760px);
        overflow-y: auto;
        border: 1px solid var(--public-border);
        border-radius: 20px;
        background: var(--public-surface);
        box-shadow: 0 24px 70px rgba(15, 35, 52, .2);
    }

    .review-form-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.25rem 1.5rem 0;
    }

    .review-form-close {
        border: 0;
        background: transparent;
        color: var(--public-muted);
        font-size: 1.35rem;
        line-height: 1;
        padding: .25rem;
    }

    .review-form-body { padding: 1rem 1.5rem 1.5rem; }

    [data-theme="dark"] .review-form-modal { background: rgba(2, 8, 23, .62); }

    @media (max-width: 575.98px) {
        .review-form-dialog { border-radius: 16px; }
        .review-form-header { padding: 1rem 1rem 0; }
        .review-form-body { padding: .75rem 1rem 1rem; }
    }
</style>
@endpush

@section('content')
<div class="page-header"><div class="container"><nav class="breadcrumb-custom mb-2"><a href="{{ route('public.home') }}">Beranda</a> / Ulasan</nav><h1>Ulasan Pelanggan</h1></div></div>

<section class="public-page-content py-5"><div class="container py-4">
    <div class="section-title"><span class="eyebrow">Cerita Pelanggan</span><h2 class="animate-text">Apa Kata Mereka?</h2><p>Ulasan yang ditampilkan telah diperiksa dan disetujui oleh admin.</p></div>
    <div class="row g-4">
        @forelse($ratings as $rating)
        <div class="col-md-6 col-lg-4 animate-card">
            <article class="card-modern p-4 h-100">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                    <div><h5 class="card-title mb-1">{{ $rating->nama }}</h5><small class="text-muted">{{ $rating->created_at->format('d M Y') }}</small></div>
                    <div class="stars" aria-label="Rating {{ $rating->rating }} dari 5">@for($i = 1; $i <= 5; $i++)<i class="bi bi-star{{ $i <= $rating->rating ? '-fill' : '' }}"></i>@endfor</div>
                </div>
                @include('public.partials.review-photo', ['rating' => $rating, 'photoClass' => 'mb-3'])
                <p class="mb-2" style="color:var(--gray-700);line-height:1.8;">{{ $rating->komentar ?: 'Pelanggan memberikan penilaian untuk Pasar Ikan Kawali.' }}</p>
                @if($rating->produk)<small class="text-muted"><i class="bi bi-fish me-1"></i>{{ $rating->produk->nama }}</small>@endif
            </article>
        </div>
        @empty
        <div class="col-12 text-center text-muted py-5"><i class="bi bi-chat-square-text fs-1 d-block mb-2"></i>Belum ada ulasan yang ditampilkan.</div>
        @endforelse
    </div>
    @if($ratings->hasPages())<div class="public-pagination mt-4">{{ $ratings->onEachSide(1)->links('components.pagination') }}</div>@endif

    <div class="text-center mt-5">
        <button type="button" class="review-form-trigger" id="openReviewForm" aria-controls="reviewFormModal" aria-expanded="false">
            <i class="bi bi-pencil-square"></i> Tulis Ulasan
        </button>
    </div>
</div></section>

<div class="review-form-modal" id="reviewFormModal" role="dialog" aria-modal="true" aria-labelledby="reviewFormTitle" aria-hidden="true">
    <div class="review-form-dialog">
        <div class="review-form-header">
            <div>
                <span class="eyebrow">Bagikan Pengalaman</span>
                <h3 id="reviewFormTitle" class="mb-1" style="color:var(--primary-900);">Tulis Ulasan Anda</h3>
                <p class="text-muted mb-0">Ulasan akan diperiksa admin sebelum ditampilkan kepada pengunjung lain.</p>
            </div>
            <button type="button" class="review-form-close" id="closeReviewForm" aria-label="Tutup formulir ulasan"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="review-form-body">
            <form action="{{ route('public.rating.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="reviewName" class="form-label fw-semibold">Nama <span class="review-required" aria-hidden="true">*</span></label>
                    <input type="text" name="nama" id="reviewName" class="form-control" value="{{ old('nama') }}" maxlength="255" required aria-required="true">
                </div>
                <div class="col-md-6">
                    <label for="reviewRating" class="form-label fw-semibold">Rating <span class="review-required" aria-hidden="true">*</span></label>
                    <select name="rating" id="reviewRating" class="form-select" required aria-required="true" {{ old('nama') ? '' : 'disabled' }}>
                        <option value="">Pilih rating</option>
                        @for($score = 5; $score >= 1; $score--)
                            <option value="{{ $score }}" {{ old('rating') == $score ? 'selected' : '' }}>{{ $score }} bintang</option>
                        @endfor
                    </select>
                    <small id="reviewRatingHelp" class="review-rating-help">Isi nama terlebih dahulu untuk memilih bintang.</small>
                </div>
                <div class="col-12">
                    <label for="reviewProductSearch" class="form-label fw-semibold">Ikan yang diulas <span class="review-required" aria-hidden="true">*</span></label>
                    @php($selectedProduct = $produkKatalog->firstWhere('id', old('produk_id')))
                    <input type="search" id="reviewProductSearch" class="form-control" list="reviewProductOptions" value="{{ $selectedProduct?->nama }}" placeholder="Ketik nama ikan untuk mencari..." autocomplete="off" required aria-required="true" {{ $produkKatalog->isEmpty() ? 'disabled' : '' }}>
                    <datalist id="reviewProductOptions">
                        @foreach($produkKatalog as $produk)
                            <option value="{{ $produk->nama }}" data-product-id="{{ $produk->id }}"></option>
                        @endforeach
                    </datalist>
                    <input type="hidden" name="produk_id" id="reviewProductId" value="{{ old('produk_id') }}">
                    <small class="review-rating-help">Ketik lalu pilih nama ikan dari saran. Ulasan akan tampil di halaman detail ikan tersebut.</small>
                    @if($produkKatalog->isEmpty())
                        <small class="d-block text-danger mt-1">Saat ini belum ada ikan aktif di katalog untuk diulas.</small>
                    @endif
                    @error('produk_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label for="reviewComment" class="form-label fw-semibold">Ulasan</label>
                    <textarea name="komentar" id="reviewComment" class="form-control" rows="4" maxlength="500" placeholder="Ceritakan pengalaman Anda..." required>{{ old('komentar') }}</textarea>
                </div>
                <div class="col-12">
                    <label for="reviewPhoto" class="form-label fw-semibold">Foto (opsional)</label>
                    <div class="review-photo-picker">
                        <input type="file" name="foto" id="reviewPhoto" class="form-control" accept="image/jpeg,image/png,image/webp">
                        <img id="reviewPhotoPreview" class="review-photo-preview" alt="Preview foto ulasan">
                    </div>
                    <small class="text-muted">JPG, PNG, atau WEBP. Maksimal 2 MB.</small>
                    @error('foto')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 text-center">
                    <button type="submit" class="btn btn-hero-primary px-4"><i class="bi bi-send me-2"></i>Kirim Ulasan</button>
                </div>
            </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const nameInput = document.getElementById('reviewName');
        const ratingInput = document.getElementById('reviewRating');
        const ratingHelp = document.getElementById('reviewRatingHelp');
        const productSearchInput = document.getElementById('reviewProductSearch');
        const productIdInput = document.getElementById('reviewProductId');
        const productOptions = Array.from(document.querySelectorAll('#reviewProductOptions option'));
        const photoInput = document.getElementById('reviewPhoto');
        const photoPreview = document.getElementById('reviewPhotoPreview');
        const reviewModal = document.getElementById('reviewFormModal');
        const openReviewForm = document.getElementById('openReviewForm');
        const closeReviewForm = document.getElementById('closeReviewForm');
        let lastFocusedElement = null;

        if (!nameInput || !ratingInput) return;

        const setReviewModal = function (open) {
            if (!reviewModal) return;
            reviewModal.classList.toggle('is-open', open);
            reviewModal.setAttribute('aria-hidden', open ? 'false' : 'true');
            openReviewForm?.setAttribute('aria-expanded', open ? 'true' : 'false');
            document.body.classList.toggle('overflow-hidden', open);
            if (open) {
                lastFocusedElement = document.activeElement;
                nameInput.focus();
            } else {
                lastFocusedElement?.focus?.();
            }
        };

        openReviewForm?.addEventListener('click', function () { setReviewModal(true); });
        closeReviewForm?.addEventListener('click', function () { setReviewModal(false); });
        reviewModal?.addEventListener('click', function (event) {
            if (event.target === reviewModal) setReviewModal(false);
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && reviewModal?.classList.contains('is-open')) setReviewModal(false);
        });

        @if($errors->any())
            setReviewModal(true);
        @endif

        const syncRatingState = function () {
            const hasName = nameInput.value.trim().length > 0;
            ratingInput.disabled = !hasName;
            ratingHelp.textContent = hasName
                ? 'Pilih jumlah bintang untuk memberikan rating.'
                : 'Isi nama terlebih dahulu untuk memilih bintang.';
        };

        nameInput.addEventListener('input', syncRatingState);
        syncRatingState();

        const syncProductSelection = function () {
            const selectedProduct = productOptions.find((option) => option.value === productSearchInput.value.trim());
            productIdInput.value = selectedProduct?.dataset.productId || '';
            productSearchInput.setCustomValidity(productIdInput.value ? '' : 'Pilih ikan dari saran katalog.');
        };

        productSearchInput?.addEventListener('input', syncProductSelection);
        productSearchInput?.addEventListener('change', syncProductSelection);

        photoInput?.addEventListener('change', function () {
            const file = this.files?.[0];
            if (!file || !file.type.startsWith('image/')) {
                photoPreview?.removeAttribute('src');
                photoPreview?.classList.remove('is-visible');
                return;
            }

            if (photoPreview) {
                photoPreview.src = URL.createObjectURL(file);
                photoPreview.classList.add('is-visible');
            }
        });
    });
</script>
@endpush
