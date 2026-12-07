@extends('public.layouts.app')

@section('title', $produk->nama)
@section('meta_description', Str::limit(strip_tags($produk->deskripsi ?? ''), 160))
@if($produk->foto)
    @section('meta_image', asset('storage/'.$produk->foto))
@endif

@section('content')
<div class="page-header">
    <div class="container">
        <nav class="breadcrumb-custom mb-2">
            <a href="{{ route('public.home') }}">Beranda</a> /
            <a href="{{ route('public.katalog') }}">Katalog</a> /
            {{ $produk->nama }}
        </nav>
        <h1>{{ $produk->nama }}</h1>
    </div>
</div>

<section class="underwater-section underwater-surface py-5">
    @include('public.partials.underwater-bg')

    <div class="container py-4 underwater-section__content">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="card-modern" style="overflow:hidden;">
                    <div class="card-img" style="height:340px;font-size:5rem;">
                        @if($produk->foto)
                            <img src="{{ asset('storage/'.$produk->foto) }}" alt="{{ $produk->nama }}">
                        @else
                            <i class="bi bi-fish"></i>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="card-modern p-4">
                    <span class="badge mb-3" style="background:linear-gradient(135deg,var(--accent-teal),var(--accent-cyan));font-size:0.8rem;padding:0.5rem 1rem;">
                        {{ $produk->tipe_produk === 'benih' ? 'Benih Ikan' : 'Ikan Konsumsi' }}
                    </span>
                    <h2 style="color:var(--primary-900);">{{ $produk->nama }}</h2>
                    
                    <div class="price mb-3" style="font-size:2rem;" id="displayHarga">
                        {{ $produk->harga_format }} <small id="displaySatuan">/ {{ $produk->satuan }}</small>
                    </div>
                    
                    <p style="color:var(--gray-700);line-height:1.8;">{{ $produk->deskripsi ?: 'Ikan air tawar berkualitas dari Pasar Ikan Kawali.' }}</p>
                    <hr>
                    <div class="row">
                        <div class="col-6"><strong>Stok tersedia:</strong><br>{{ $produk->stok_format }} {{ $produk->satuan }}</div>
                        <div class="col-6"><strong>Kategori:</strong><br>{{ $produk->kategori->nama }}</div>
                    </div>
                    <hr>

                    @if($produk->stok > 0)
                    <form action="{{ route('public.cart.add') }}" method="POST" class="mt-3">
                        @csrf
                        <input type="hidden" name="produk_id" value="{{ $produk->id }}">
                        
                        <div class="d-flex gap-2 align-items-end mb-3 flex-wrap">
                            <div style="max-width:120px;">
                                <label class="form-label fw-semibold small">Jumlah</label>
                                <div class="input-group">
                                    <input type="number" id="cartQuantity" name="qty" class="form-control" value="{{ $produk->satuan === 'kg' ? '0.5' : '1' }}" min="{{ $produk->satuan === 'kg' ? '0.5' : '1' }}" step="{{ $produk->satuan === 'kg' ? '0.1' : '1' }}" max="{{ $produk->stok }}" required>
                                    <span class="input-group-text bg-light fw-bold">{{ $produk->satuan }}</span>
                                </div>
                            </div>
                            
                            {{-- Dropdown Satuan untuk Benih --}}
                            @if($produk->tipe_produk === 'benih')
                            <div style="max-width:120px;">
                                <label class="form-label fw-semibold small">Satuan</label>
                                <select id="cartUnit" name="satuan" class="form-select" required>
                                    <option value="kg">Kg</option>
                                    <option value="ekor">Ekor</option>
                                </select>
                            </div>
                            @else
                                <input type="hidden" name="satuan" value="{{ $produk->satuan }}">
                            @endif

                            <button type="submit" class="btn btn-hero-primary flex-grow-1" style="min-height: 38px;">
                                <i class="bi bi-cart-plus me-2"></i> Tambah ke Keranjang
                            </button>
                        </div>
                    </form>
                    @else
                        <div class="alert alert-warning">Stok habis.</div>
                    @endif
                    
                    @if($profil->whatsapp)
                        <a href="https://wa.me/{{ $profil->whatsapp_url_number }}?text={{ rawurlencode('Halo, saya ingin menanyakan ketersediaan '.$produk->nama) }}" target="_blank" class="btn btn-success mt-2 w-100"><i class="bi bi-whatsapp me-2"></i>Tanya Stok via WhatsApp</a>
                    @endif
                </div>
            </div>
        </div>

        {{-- Ulasan --}}
        <div class="mt-5">
            <h3 style="color:var(--primary-900);margin-bottom:1.5rem;"><i class="bi bi-star me-2" style="color:var(--accent-gold);"></i> Ulasan Pembeli</h3>
            @forelse($produk->ratings()->approved()->latest()->take(5)->get() as $r)
            <div class="card-modern product-review-card p-3 mb-2">
                <strong>{{ $r->nama }}</strong>
                <span class="stars ms-2">
                    @for($i=1; $i<=5; $i++)
                        <i class="bi bi-star{{ $i <= $r->rating ? '-fill' : '' }}"></i>
                    @endfor
                </span>
                @include('public.partials.review-photo', ['rating' => $r, 'photoClass' => 'mt-2 mb-2'])
                <p style="margin:0.5rem 0 0;color:var(--gray-700);font-size:0.92rem;">{{ $r->komentar }}</p>
            </div>
            @empty
            <p class="text-muted">Belum ada ulasan untuk produk ini.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    const cartUnit = document.getElementById('cartUnit');
    const cartQuantity = document.getElementById('cartQuantity');

    if (cartUnit && cartQuantity) {
        const updateQuantityConstraints = () => {
            const isKilogram = cartUnit.value === 'kg';
            const minimumQuantity = isKilogram ? '0.5' : '1';

            cartQuantity.min = minimumQuantity;
            cartQuantity.step = isKilogram ? '0.1' : '1';

            const quantity = Number(cartQuantity.value);
            if (quantity < Number(minimumQuantity) || (!isKilogram && !Number.isInteger(quantity))) {
                cartQuantity.value = minimumQuantity;
            }
        };

        cartUnit.addEventListener('change', updateQuantityConstraints);
        updateQuantityConstraints();
    }
</script>
@endpush