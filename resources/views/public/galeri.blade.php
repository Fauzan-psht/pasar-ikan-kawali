@extends('public.layouts.app')

@section('title', 'Galeri Pasar')

@push('styles')
<style>
    .gallery-detail-modal .modal-body {
        overflow-y: auto;
    }

    .gallery-detail-image {
        display: block;
        width: 100%;
        height: min(42vh, 360px);
        object-fit: cover;
    }

    .gallery-detail-description {
        color: var(--gray-700);
        line-height: 1.7;
    }

    @media (max-width: 575.98px) {
        .gallery-detail-image {
            height: min(34vh, 240px);
        }
    }
</style>
@endpush

@section('content')
<div class="page-header"><div class="container"><nav class="breadcrumb-custom mb-2"><a href="{{ route('public.home') }}">Beranda</a> / Galeri</nav><h1>Galeri {{ $profil->nama }}</h1></div></div>
<section class="public-page-content py-5"><div class="container py-4">
    <div class="section-title"><span class="eyebrow">Tentang Pasar Ikan</span><h2 class="animate-text">Kegiatan dan Suasana Pasar</h2><p>Lihat lebih dekat Pasar Ikan Kawali melalui galeri kami.</p></div>
    <div class="row g-4">
        @forelse($galeris as $galeri)
        <div class="col-md-6 col-lg-4 animate-card"><div class="card-modern"><div class="card-img"><img src="{{ asset('storage/'.$galeri->gambar) }}" alt="{{ $galeri->judul }}"></div><div class="card-body"><h5 class="card-title">{{ $galeri->judul }}</h5>@if($galeri->deskripsi)<p class="mb-0" style="color:var(--gray-700);">{{ Str::limit($galeri->deskripsi, 110) }}</p>@endif<div class="mt-3"><button type="button" class="btn btn-detail" data-bs-toggle="modal" data-bs-target="#detailGaleri{{ $galeri->id }}">Lihat Detail <i class="bi bi-eye ms-1"></i></button></div></div></div></div>
        <div class="modal fade gallery-detail-modal" id="detailGaleri{{ $galeri->id }}" tabindex="-1" aria-labelledby="detailGaleriLabel{{ $galeri->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="detailGaleriLabel{{ $galeri->id }}">{{ $galeri->judul }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <img src="{{ asset('storage/'.$galeri->gambar) }}" alt="{{ $galeri->judul }}" class="gallery-detail-image rounded-3 mb-3">
                        <p class="gallery-detail-description mb-0" style="white-space:pre-line;">{{ $galeri->deskripsi ?: 'Tidak ada deskripsi untuk foto ini.' }}</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center text-muted py-5">Galeri sedang disiapkan.</div>
        @endforelse
    </div>
</div></section>
@endsection
