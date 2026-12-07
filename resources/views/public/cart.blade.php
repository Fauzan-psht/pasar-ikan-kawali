@extends('public.layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="page-header">
    <div class="container">
        <nav class="breadcrumb-custom mb-2"><a href="{{ route('public.home') }}">Beranda</a> / Keranjang</nav>
        <h1>Keranjang Belanja</h1>
    </div>
</div>

<section class="py-5">
    <div class="container py-4">
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        <div id="cart-update-error" class="alert alert-danger d-none" role="alert" aria-live="polite"></div>

        @if(count($cart) > 0)
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="panel p-4 bg-white rounded shadow-sm border">
                    <table class="table align-middle cart-table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th width="120">Jumlah</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $total = 0; @endphp
                            @foreach($cart as $id => $details)
                                @php $total += $details['harga'] * $details['qty'] @endphp
                                <tr>
                                    <td data-label="Produk">
                                        <div class="d-flex align-items-center gap-3">
                                            @if($details['foto'])
                                                <img src="{{ asset('storage/'.$details['foto']) }}" width="60" height="60" class="rounded object-fit-cover" alt="{{ $details['nama'] }}">
                                            @endif
                                            <div>
                                                <div class="fw-bold">{{ $details['nama'] }}</div>
                                                <small class="text-muted">{{ $details['satuan'] }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td data-label="Harga">Rp {{ number_format($details['harga'], 0, ',', '.') }}</td>
                                    <td data-label="Jumlah">
                                        <input type="number" class="form-control form-control-sm update-cart" data-id="{{ $id }}" data-original-value="{{ $details['qty'] }}" value="{{ $details['qty'] }}" min="{{ ($details['satuan'] ?? 'kg') === 'kg' ? '0.5' : '1' }}" step="{{ ($details['satuan'] ?? 'kg') === 'kg' ? '0.1' : '1' }}" aria-label="Jumlah {{ $details['nama'] }}">
                                    </td>
                                    <td data-label="Subtotal" class="fw-bold">Rp {{ number_format($details['harga'] * $details['qty'], 0, ',', '.') }}</td>
                                    <td data-label="Hapus">
                                        <button class="btn btn-sm btn-danger remove-from-cart" data-id="{{ $id }}" aria-label="Hapus {{ $details['nama'] }}"><i class="bi bi-trash"></i></button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="panel p-4 bg-white rounded shadow-sm border">
                    <h5 class="fw-bold mb-3">Ringkasan Belanja</h5>
                    
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Total Harga</span>
                        <span class="fw-bold fs-5 text-primary">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    {{-- INPUT NAMA PEMBELI --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Anda <span class="text-danger">*</span></label>
                        <input type="text" id="namaPembeli" class="form-control" placeholder="Masukkan nama agar tidak tertukar" required>
                    </div>

                    {{-- INPUT ALAMAT --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat / Catatan Tambahan <span class="text-danger">*</span></label>
                        <textarea id="alamatPembeli" class="form-control" rows="2" placeholder="Contoh: Diambil sendiri di pasar / Kirim ke Jl. Raya No 1" required></textarea>
                    </div>

                    <!-- TOMBOL DENGAN ID (TANPA ONCLICK) -->
                    <button type="button" id="btnCheckoutWA" class="btn btn-success w-100 py-2 fw-bold">
                        <i class="bi bi-whatsapp me-2"></i> Checkout via WhatsApp
                    </button>
                    
                    <a href="{{ route('public.katalog') }}" class="btn btn-outline-secondary w-100 py-2 mt-2">Lanjut Belanja</a>
                </div>
            </div>
        </div>
        @else
        <div class="text-center py-5">
            <i class="bi bi-cart-x display-1 text-muted"></i>
            <h3 class="mt-3">Keranjang Anda Kosong</h3>
            <p class="text-muted mb-4">Yuk, cari ikan segar untuk kebutuhan Anda!</p>
            <a href="{{ route('public.katalog') }}" class="btn btn-hero-primary">Lihat Katalog</a>
        </div>
        @if($pendingWhatsappOrder)
        <div class="panel p-4 bg-white rounded shadow-sm border mx-auto mt-3" style="max-width: 600px;">
            <h5 class="fw-bold"><i class="bi bi-whatsapp text-success me-2"></i>Menunggu konfirmasi WhatsApp</h5>
            <p class="mb-2">Pesanan <strong>{{ $pendingWhatsappOrder->nomor }}</strong> sudah dicadangkan dan stok dikurangi sementara.</p>
            <p class="text-muted">Batas konfirmasi: {{ $pendingWhatsappOrder->whatsapp_expires_at->format('d/m/Y H:i') }}. Jika belum dikonfirmasi dalam 15 menit, pesanan dibatalkan dan stok dikembalikan otomatis.</p>
            <div id="whatsapp-order-error" class="alert alert-danger d-none" role="alert" aria-live="polite"></div>
            <button type="button" id="confirmWhatsappOrder" class="btn btn-success w-100">
                Saya sudah mengirim pesanan ke WhatsApp
            </button>
        </div>
        @endif
        @endif
    </div>
</section>
@endsection

@push('styles')
<style>
    @media (max-width: 767.98px) {
        .cart-table thead { display: none; }
        .cart-table, .cart-table tbody, .cart-table tr, .cart-table td { display: block; width: 100%; }
        .cart-table tr {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.25rem 0.75rem;
            padding: 0.75rem 0;
            border-bottom: 1px solid #e2e8f0;
        }
        .cart-table td { padding: 0.35rem 0; border: 0; text-align: left !important; }
        .cart-table td::before {
            content: attr(data-label);
            display: block;
            margin-bottom: 0.2rem;
            color: #64748b;
            font-size: 0.72rem;
            font-weight: 600;
        }
        .cart-table td:first-child { grid-column: 1 / -1; }
        .cart-table td:first-child::before { display: none; }
        .cart-table td:last-child { display: flex; justify-content: flex-end; align-items: center; }
        .cart-table .update-cart { max-width: 6rem; min-height: 42px; }
        .cart-table .remove-from-cart { min-width: 42px; min-height: 42px; }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        
        // 1. LOGIKA TOMBOL CHECKOUT WA
        const btnCheckout = document.getElementById('btnCheckoutWA');
        if (btnCheckout) {
            btnCheckout.addEventListener('click', async function() {
                const nama = document.getElementById('namaPembeli').value.trim();
                const alamat = document.getElementById('alamatPembeli').value.trim();
                
                if (!nama) {
                    alert('Mohon isi Nama Anda terlebih dahulu!');
                    return;
                }
                if (!alamat) {
                    alert('Mohon isi Alamat atau Catatan Anda!');
                    return;
                }

                const whatsappWindow = window.open('about:blank', '_blank');
                if (!whatsappWindow) {
                    alert('Izinkan pop-up untuk membuka WhatsApp, lalu coba lagi.');
                    return;
                }

                btnCheckout.disabled = true;
                btnCheckout.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Membuat pesanan...';

                try {
                    const response = await fetch('{{ route("public.cart.whatsapp.checkout") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ nama, alamat })
                    });
                    const result = await response.json().catch(() => ({}));

                    if (!response.ok) {
                        const validationMessage = result.errors
                            ? Object.values(result.errors).flat()[0]
                            : null;
                        throw new Error(validationMessage || result.message || 'Checkout gagal diproses.');
                    }

                    whatsappWindow.opener = null;
                    whatsappWindow.location.href = result.whatsapp_url;
                    window.location.assign(result.cart_url);
                } catch (error) {
                    whatsappWindow.close();
                    btnCheckout.disabled = false;
                    btnCheckout.innerHTML = '<i class="bi bi-whatsapp me-2"></i> Checkout via WhatsApp';
                    alert(error.message || 'Checkout tidak berhasil. Periksa koneksi, lalu muat ulang keranjang sebelum mencoba lagi.');
                }
            });
        }

        const confirmWhatsappOrder = document.getElementById('confirmWhatsappOrder');
        if (confirmWhatsappOrder) {
            confirmWhatsappOrder.addEventListener('click', async function() {
                const errorElement = document.getElementById('whatsapp-order-error');
                confirmWhatsappOrder.disabled = true;
                confirmWhatsappOrder.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Mengonfirmasi pesanan...';

                try {
                    const response = await fetch('{{ route("public.cart.whatsapp.confirm") }}', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    });
                    const result = await response.json().catch(() => ({}));

                    if (!response.ok) {
                        throw new Error(result.message || 'Pesanan tidak dapat dikonfirmasi.');
                    }

                    window.location.assign(result.cart_url);
                } catch (error) {
                    errorElement.textContent = error.message || 'Konfirmasi gagal. Muat ulang halaman untuk melihat status pesanan.';
                    errorElement.classList.remove('d-none');
                    confirmWhatsappOrder.disabled = false;
                    confirmWhatsappOrder.textContent = 'Saya sudah mengirim pesanan ke WhatsApp';
                }
            });
        }

        // 2. LOGIKA UPDATE QTY KERANJANG
        document.querySelectorAll('.update-cart').forEach(input => {
            input.addEventListener('change', function() {
                const inputElement = this;
                const id = inputElement.getAttribute('data-id');
                const qty = inputElement.value;
                const errorElement = document.getElementById('cart-update-error');

                inputElement.disabled = true;
                if (window.showLoading) window.showLoading('MEMPERBARUI KERANJANG...');

                fetch('{{ route("public.cart.update") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ id: id, qty: qty })
                }).then(async response => {
                    if (!response.ok) {
                        if (window.hideLoading) window.hideLoading();
                        inputElement.disabled = false;
                        const result = await response.json();
                        const message = result.errors && result.errors.qty
                            ? result.errors.qty[0]
                            : (result.message || 'Jumlah keranjang tidak dapat diperbarui.');

                        errorElement.textContent = message;
                        errorElement.classList.remove('d-none');
                        inputElement.value = inputElement.dataset.originalValue;
                        return;
                    }
                    sessionStorage.setItem('center_success', 'Jumlah produk di keranjang berhasil diperbarui.');
                    window.location.reload();
                }).catch(() => {
                    if (window.hideLoading) window.hideLoading();
                    inputElement.disabled = false;
                    errorElement.textContent = 'Jumlah keranjang gagal diperbarui.';
                    errorElement.classList.remove('d-none');
                    inputElement.value = inputElement.dataset.originalValue;
                });
            });
        });

        // 3. LOGIKA HAPUS PRODUK
        document.querySelectorAll('.remove-from-cart').forEach(btn => {
            btn.addEventListener('click', function() {
                const button = this;
                const id = button.getAttribute('data-id');

                const runRemove = () => {
                    button.disabled = true;
                    if (window.showLoading) window.showLoading('MENGHAPUS PRODUK...');

                    fetch('{{ route("public.cart.remove") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ id: id })
                    })
                    .then(() => {
                        sessionStorage.setItem('center_success', 'Produk berhasil dihapus dari keranjang.');
                        window.location.reload();
                    })
                    .catch(() => {
                        if (window.hideLoading) window.hideLoading();
                        button.disabled = false;
                    });
                };

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Hapus Produk?',
                        text: 'Produk ini akan dihapus dari keranjang belanja Anda.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#EF4444',
                        cancelButtonColor: '#64748B',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) runRemove();
                    });
                } else if (confirm('Hapus produk ini dari keranjang?')) {
                    runRemove();
                }
            });
        });

    });
</script>
@endpush