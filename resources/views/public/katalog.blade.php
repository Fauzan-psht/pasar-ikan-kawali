@extends('public.layouts.app')

@section('title', 'Katalog Ikan')

@section('content')
<div class="page-header">
    <div class="container">
        <nav class="breadcrumb-custom mb-2"><a href="{{ route('public.home') }}">Beranda</a> / Katalog</nav>
        <h1 class="animate-text">Katalog Ikan Air Tawar</h1>
    </div>
</div>

<section class="underwater-section underwater-surface py-5">
    @include('public.partials.underwater-bg')

    <div class="container py-4 underwater-section__content">
        {{-- Filter --}}
        <div class="d-flex flex-wrap gap-2 mb-4 justify-content-center animate-card">
            <a href="{{ route('public.katalog') }}" class="btn {{ request('tipe') ? 'btn-outline-secondary' : 'btn-hero-primary' }} btn-sm px-3">
                Semua
            </a>
            <a href="{{ route('public.katalog', ['tipe'=>'konsumsi']) }}" class="btn {{ request('tipe')==='konsumsi' ? 'btn-hero-primary' : 'btn-outline-secondary' }} btn-sm px-3">
                Ikan Konsumsi (per kg)
            </a>
            <a href="{{ route('public.katalog', ['tipe'=>'benih']) }}" class="btn {{ request('tipe')==='benih' ? 'btn-hero-primary' : 'btn-outline-secondary' }} btn-sm px-3">
                Benih Ikan (per ekor)
            </a>
        </div>

        <div class="row g-4 public-product-grid">
            @forelse($produks as $p)
            {{-- TAMBAHAN CLASS animate-card DI SINI --}}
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
                        <p style="color:var(--gray-700);font-size:0.88rem;margin-top:0.5rem;">Stok: {{ $p->stok_format }} {{ $p->satuan }}</p>
                        <a href="{{ route('public.produk.detail', $p->slug) }}" class="btn btn-detail">
                            Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center text-muted py-5">Belum ada produk.</div>
            @endforelse
        </div>

        {{-- PAGINATION KUSTOM MILIKMU (TIDAK DIUBAH) --}}
        <div class="public-pagination mt-4">{{ $produks->onEachSide(1)->links('components.pagination') }}</div>
    </div>
</section>
@endsection

@push('styles')
<style>
    .public-pagination .pagination { margin-bottom: 0; }
    .public-pagination .page-link {
        display: inline-flex;
        min-width: 2.25rem;
        min-height: 2.25rem;
        align-items: center;
        justify-content: center;
        color: var(--primary-700);
        border-color: var(--gray-200);
    }
    .public-pagination .page-item.active .page-link {
        background-color: var(--primary-600);
        border-color: var(--primary-600);
        color: #fff;
    }
    .public-pagination .page-link:focus {
        box-shadow: 0 0 0 0.2rem rgba(20, 184, 166, 0.18);
    }
    .public-pagination .small { font-size: 0.82rem; }

    @media (max-width: 575.98px) {
        .public-pagination .page-link { min-width: 2.6rem; min-height: 2.6rem; }
    }
</style>
@endpush
