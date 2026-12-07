@extends('public.layouts.app')

@section('title', 'Beranda')

@push('styles')
<style>
    /* ====== LAYANAN KAMI: SELARAS DENGAN LATAR PUBLIK ====== */
    .layanan-underwater {
        background:
            radial-gradient(ellipse 75% 50% at 18% 0%, rgba(20, 184, 166, 0.045) 0%, transparent 65%),
            radial-gradient(ellipse 65% 45% at 85% 15%, rgba(6, 182, 212, 0.035) 0%, transparent 60%),
            linear-gradient(175deg, #eaf5f8 0%, #e3f1f5 52%, #dceef3 100%);
        color: var(--gray-900);
    }

    [data-theme="dark"] .layanan-underwater {
        background:
            radial-gradient(ellipse 75% 50% at 18% 0%, rgba(20, 184, 166, 0.045) 0%, transparent 65%),
            radial-gradient(ellipse 65% 45% at 85% 15%, rgba(6, 182, 212, 0.035) 0%, transparent 60%),
            linear-gradient(175deg, #14283b 0%, #122438 52%, #102031 100%);
    }

    .layanan-underwater .underwater-section__texture {
        opacity: 0.05;
    }

    [data-theme="dark"] .layanan-underwater .underwater-section__texture {
        opacity: 0.04;
    }

    .layanan-underwater .section-title .eyebrow {
        display: inline-flex;
        align-items: center;
        padding: 0.3rem 0.85rem;
        border-radius: 999px;
        background: rgba(20, 184, 166, 0.1);
        border: 1px solid rgba(94, 234, 212, 0.18);
        color: #138b91 !important;
        font-size: 0.78rem;
        letter-spacing: 0.14em;
    }

    .layanan-underwater .section-title h2,
    .layanan-underwater .section-title h2 .gsap-word {
        color: var(--primary-900) !important;
    }

    .layanan-underwater .section-title p {
        color: #526b7c !important;
    }

    .layanan-underwater .layanan-card {
        height: 100%;
        padding: 2rem 1.6rem;
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.56);
        border: 1px solid rgba(93, 151, 169, 0.18);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.58), 0 10px 24px rgba(40, 93, 112, 0.08);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        transition: transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
    }

    [data-theme="dark"] .layanan-underwater .layanan-card {
        background: rgba(17, 35, 54, 0.56);
        border-color: rgba(148, 190, 204, 0.18);
    }

    .layanan-underwater .layanan-card:hover {
        transform: translateY(-4px);
        border-color: rgba(94, 234, 212, 0.28);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.1), 0 16px 32px rgba(5, 16, 30, 0.26);
    }

    .layanan-underwater .feature-icon {
        width: 64px;
        height: 64px;
        background: linear-gradient(135deg, rgba(20, 184, 166, 0.15), rgba(6, 182, 212, 0.09));
        border: 1px solid rgba(94, 234, 212, 0.2);
        color: #168d95;
        border-radius: 16px;
        box-shadow: 0 6px 14px rgba(20, 184, 166, 0.1);
    }

    .layanan-underwater .layanan-card h4 {
        color: var(--primary-900) !important;
        font-size: 1.15rem;
        margin-bottom: 0.6rem;
    }

    .layanan-underwater .layanan-card p {
        color: #526b7c !important;
        font-size: 0.95rem;
        line-height: 1.65;
        margin-bottom: 0;
    }

    [data-theme="dark"] .layanan-underwater .section-title h2,
    [data-theme="dark"] .layanan-underwater .section-title h2 .gsap-word,
    [data-theme="dark"] .layanan-underwater .layanan-card h4 {
        color: #e5f1f5 !important;
    }

    [data-theme="dark"] .layanan-underwater .section-title p,
    [data-theme="dark"] .layanan-underwater .layanan-card p {
        color: #b2c7d3 !important;
    }

    @media (max-width: 767.98px) {
        .layanan-underwater .layanan-card {
            padding: 1.5rem 1.25rem;
        }
    }
</style>
@endpush

@section('content')

{{-- HERO --}}
<section class="hero {{ $profil->banner ? 'has-banner' : '' }}" @if($profil->banner) style="--hero-banner: url('{{ asset('storage/'.$profil->banner) }}')" @endif>
    <div class="container hero-content">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="animate-text">
                    Ikan Air Tawar Segar & Berkualitas untuk Keluarga Anda
                </h1>
                <p class="lead animate-text">
                    {{ $profil->deskripsi }}
                </p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="{{ route('public.katalog') }}" class="btn btn-hero-primary">
                        <i class="bi bi-shop me-2"></i> Lihat Katalog
                    </a>
                    <a href="{{ route('public.kontak') }}" class="btn btn-hero-outline">
                        <i class="bi bi-geo-alt me-2"></i> Lokasi Kami
                    </a>
                </div>
            </div>
            <div class="col-lg-5 animate-card">
                <div style="background:rgba(255,255,255,0.08);border-radius:24px;padding:2rem;backdrop-filter:blur(12px);border:1px solid rgba(255,255,255,0.15);">
                    <div class="text-center mb-4" style="font-size:5rem;">
                        <i class="bi bi-fish" style="color:var(--accent-teal);"></i>
                    </div>
                    <h4 class="text-white text-center" style="font-size:1.1rem;">Kunjungi dan Hubungi Kami</h4>
                    <p class="text-center" style="font-size:0.9rem;color:rgba(255,255,255,0.75);">
                        Lihat pilihan ikan kami dan hubungi pasar melalui WhatsApp untuk informasi ketersediaan dan pembelian.
                    </p>
                </div>
                <div class="hero-social-links" aria-label="Media sosial pasar">
                    <a href="{{ $profil->facebook ?: '#' }}" @if($profil->facebook) target="_blank" rel="noopener noreferrer" @else aria-disabled="true" @endif class="social-hero-icon facebook {{ $profil->facebook ? '' : 'is-disabled' }}" aria-label="Facebook" title="{{ $profil->facebook ? 'Facebook' : 'Facebook belum diatur' }}"><i class="bi bi-facebook"></i></a>
                    <a href="{{ $profil->instagram ?: '#' }}" @if($profil->instagram) target="_blank" rel="noopener noreferrer" @else aria-disabled="true" @endif class="social-hero-icon instagram {{ $profil->instagram ? '' : 'is-disabled' }}" aria-label="Instagram" title="{{ $profil->instagram ? 'Instagram' : 'Instagram belum diatur' }}"><i class="bi bi-instagram"></i></a>
                    <a href="{{ $profil->tiktok ?: '#' }}" @if($profil->tiktok) target="_blank" rel="noopener noreferrer" @else aria-disabled="true" @endif class="social-hero-icon tiktok {{ $profil->tiktok ? '' : 'is-disabled' }}" aria-label="TikTok" title="{{ $profil->tiktok ? 'TikTok' : 'TikTok belum diatur' }}"><i class="bi bi-tiktok"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- LAYANAN --}}
<section class="underwater-section layanan-underwater py-5">
    @include('public.partials.underwater-bg')

    <div class="container py-5 underwater-section__content">
        <div class="section-title">
            <span class="eyebrow">Layanan Kami</span>
            <h2 class="animate-text">Kenapa Belanja di Pasar Ikan Kawali?</h2>
            <p>Kami hadir dengan komitmen kualitas, kesegaran, dan kemudahan untuk Anda.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4 animate-card">
                <div class="text-center layanan-card">
                    <div class="feature-icon"><i class="bi bi-droplet-half"></i></div>
                    <h4>Selalu Segar</h4>
                    <p>Ikan air tawar langsung dari kolam, dipasok setiap hari.</p>
                </div>
            </div>
            <div class="col-md-4 animate-card">
                <div class="text-center layanan-card">
                    <div class="feature-icon"><i class="bi bi-tags"></i></div>
                    <h4>Harga Bersaing</h4>
                    <p>Harga transparan per kg untuk konsumsi, per ekor untuk benih.</p>
                </div>
            </div>
            <div class="col-md-4 animate-card">
                <div class="text-center layanan-card">
                    <div class="feature-icon"><i class="bi bi-truck"></i></div>
                    <h4>Ambil atau Kirim</h4>
                    <p>Ambil di pasar atau minta dikirim ke alamat Anda.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- KATALOG HIGHLIGHT --}}
<section class="underwater-section underwater-surface py-5">
    @include('public.partials.underwater-bg')

    <div class="container py-5 underwater-section__content">
        <div class="section-title">
            <span class="eyebrow">Katalog Ikan</span>
            <h2 class="animate-text">Pilihan Ikan Air Tawar</h2>
                    <p>Ikan konsumsi per kg dan benih per ekor, tersedia untuk pembelian langsung di kasir pasar.</p>
        </div>
        <div class="row g-4">
            @forelse($produkUnggulan as $p)
            <div class="col-md-6 col-lg-4 animate-card">
                <div class="card-modern">
                    <div class="card-img">
                        <span class="badge-tipe {{ $p->tipe_produk === 'benih' ? 'benih' : '' }}">
                            {{ $p->tipe_produk === 'benih' ? 'Benih' : 'Konsumsi' }}
                        </span>
                        <img
                            src="{{ $p->catalog_image['url'] }}"
                            class="{{ $p->catalog_image['is_fallback'] ? 'catalog-fallback-image' : '' }}"
                            alt="{{ $p->catalog_image['is_fallback'] ? 'Foto sementara '.$p->nama : $p->nama }}"
                            loading="lazy"
                        >
                        @if($p->catalog_image['is_fallback'])
                            <a
                                class="catalog-image-credit"
                                href="{{ $p->catalog_image['source'] }}"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                Foto sementara: {{ $p->catalog_image['credit'] }}
                            </a>
                        @endif
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">{{ $p->nama }}</h5>
                        <div class="price">
                            {{ $p->harga_format }} <small>/ {{ $p->satuan }}</small>
                        </div>
                        <a href="{{ route('public.produk.detail', $p->slug) }}" class="btn btn-detail">
                            Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center text-muted">Belum ada produk.</div>
            @endforelse
        </div>
        <div class="text-center mt-5">
            <a href="{{ route('public.katalog') }}" class="btn btn-hero-primary">
                Lihat Semua Produk <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</section>

{{-- ULASAN PELANGGAN --}}
<section class="underwater-section underwater-surface py-5">
    @include('public.partials.underwater-bg')

    <div class="container py-5 underwater-section__content">
        <div class="section-title">
            <span class="eyebrow">Ulasan Pelanggan</span>
            <h2 class="animate-text">Pengalaman Berbelanja di Pasar Kami</h2>
            <p>Ulasan pelanggan yang telah disetujui oleh admin.</p>
        </div>
        <div class="row g-4">
            @forelse($ulasanTerbaru as $rating)
            <div class="col-md-4 animate-card">
                <div class="card-modern p-4 h-100">
                    <div class="stars mb-2">@for($i = 1; $i <= 5; $i++)<i class="bi bi-star{{ $i <= $rating->rating ? '-fill' : '' }}"></i>@endfor</div>
                    @include('public.partials.review-photo', ['rating' => $rating, 'photoClass' => 'mb-3'])
                    <p style="color:var(--gray-700);line-height:1.8;">{{ $rating->komentar ?: 'Pelanggan memberikan penilaian untuk Pasar Ikan Kawali.' }}</p>
                    <strong>{{ $rating->nama }}</strong>
                </div>
            </div>
            @empty
            <div class="col-12 text-center text-muted">Belum ada ulasan yang ditampilkan.</div>
            @endforelse
        </div>
        <div class="text-center mt-4"><a href="{{ route('public.ulasan') }}" class="btn btn-hero-primary">Lihat Semua Ulasan <i class="bi bi-arrow-right ms-1"></i></a></div>
    </div>
</section>

{{-- LOKASI / MAPS --}}
<section class="underwater-section underwater-surface py-5">
    @include('public.partials.underwater-bg')

    <div class="container py-5 underwater-section__content">
        <div class="section-title">
            <span class="eyebrow">Lokasi Kami</span>
            <h2 class="animate-text">Kunjungi Pasar Ikan Kawali</h2>
            <p>{{ $profil->alamat }}</p>
        </div>
        <div class="maps-wrapper animate-card">
            @include('public.partials.map')
        </div>
        @if($profil->maps_url)
        <div class="text-center mt-4">
            <a href="{{ $profil->maps_url }}" target="_blank" class="btn btn-hero-primary">
                <i class="bi bi-geo-alt-fill me-2"></i> Buka di Google Maps
            </a>
        </div>
        @endif
    </div>
</section>

@endsection
