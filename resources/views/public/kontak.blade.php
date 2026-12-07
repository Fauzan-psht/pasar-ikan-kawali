@extends('public.layouts.app')

@section('title', 'Kontak & Lokasi')

@push('styles')
<style>
    .contact-social-links { display: flex; gap: .65rem; margin-top: 1rem; }
    .contact-social-icon {
        width: 42px;
        height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        color: #fff;
        text-decoration: none;
        transition: transform .2s ease, opacity .2s ease;
    }
    .contact-social-icon:hover { color: #fff; transform: translateY(-2px); }
    .contact-social-icon.facebook { background: #1877f2; }
    .contact-social-icon.instagram { background: linear-gradient(135deg, #833ab4, #fd1d1d 55%, #fcb045); }
    .contact-social-icon.tiktok { background: #111827; }
    .contact-social-icon.is-disabled { opacity: 1; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="container">
        <nav class="breadcrumb-custom mb-2"><a href="{{ route('public.home') }}">Beranda</a> / Kontak</nav>
        <h1>Kontak & Lokasi</h1>
    </div>
</div>

<section class="public-page-content py-5">
    <div class="container py-4">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="card-modern p-4">
                    <h4 style="color:var(--primary-900);margin-bottom:1rem;">Informasi Kontak</h4>
                    @if($profil->alamat)
                    <p><i class="bi bi-geo-alt-fill me-2" style="color:var(--primary-600);"></i>{{ $profil->alamat }}</p>
                    @endif
                    @if($profil->telepon)
                    <p><i class="bi bi-telephone-fill me-2" style="color:var(--primary-600);"></i>{{ $profil->telepon }}</p>
                    @endif
                    @if($profil->whatsapp)
                    <p><i class="bi bi-whatsapp me-2" style="color:var(--accent-teal);"></i>{{ $profil->whatsapp }}</p>
                    <a href="https://wa.me/{{ $profil->whatsapp_url_number }}" target="_blank" class="btn btn-success w-100 mb-2"><i class="bi bi-whatsapp me-2"></i>Hubungi via WhatsApp</a>
                    @endif
                    @if($profil->email)
                    <p><i class="bi bi-envelope-fill me-2" style="color:var(--primary-600);"></i>{{ $profil->email }}</p>
                    @endif
                    @if($profil->jam_buka)
                    <p><i class="bi bi-clock-fill me-2" style="color:var(--primary-600);"></i>{{ $profil->jam_buka }}</p>
                    @endif
                    @if($profil->maps_url)
                    <a href="{{ $profil->maps_url }}" target="_blank" class="btn btn-hero-primary w-100 mt-3">
                        <i class="bi bi-geo-alt-fill me-2"></i> Buka Google Maps
                    </a>
                    @endif
                    <div class="mt-4 pt-3 border-top">
                        <h5 style="color:var(--primary-900);">Sosial Media</h5>
                        <div class="contact-social-links">
                            <a href="{{ $profil->facebook ?: 'https://www.facebook.com' }}" target="_blank" rel="noopener noreferrer" class="contact-social-icon facebook" aria-label="Facebook" title="{{ $profil->facebook ? 'Facebook Pasar Ikan Kawali' : 'Facebook' }}"><i class="bi bi-facebook"></i></a>
                            <a href="{{ $profil->instagram ?: 'https://www.instagram.com' }}" target="_blank" rel="noopener noreferrer" class="contact-social-icon instagram" aria-label="Instagram" title="{{ $profil->instagram ? 'Instagram Pasar Ikan Kawali' : 'Instagram' }}"><i class="bi bi-instagram"></i></a>
                            <a href="{{ $profil->tiktok ?: 'https://www.tiktok.com' }}" target="_blank" rel="noopener noreferrer" class="contact-social-icon tiktok" aria-label="TikTok" title="{{ $profil->tiktok ? 'TikTok Pasar Ikan Kawali' : 'TikTok' }}"><i class="bi bi-tiktok"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="maps-wrapper">
                    @include('public.partials.map')
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
