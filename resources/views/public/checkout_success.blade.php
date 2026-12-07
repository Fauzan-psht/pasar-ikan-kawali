@extends('public.layouts.app')

@section('title', 'Pembayaran & Status Pesanan')

@section('content')
@php
    $isQris = $payment && $payment->metode === 'qris';
    $isPaid = in_array($pesanan->status, ['confirmed', 'processing', 'ready', 'completed'], true);
    $isExpired = in_array($pesanan->status, ['expired', 'cancelled'], true);
    $isPendingQris = $isQris && $pesanan->status === 'pending_payment';
@endphp

<div class="page-header">
    <div class="container">
        <nav class="breadcrumb-custom mb-2"><a href="{{ route('public.home') }}">Beranda</a> / Status Pesanan</nav>
        <h1>{{ $isPendingQris ? 'QRIS Payment Gateway' : 'Status Pesanan' }}</h1>
    </div>
</div>

<section class="py-5">
    <div class="container py-3">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-xl-6">
                <div class="card-modern p-4 p-md-5 text-center" id="paymentGatewayCard">
                    {{-- HEADER STATUS --}}
                    <div class="mb-3" id="iconSuccess">
                        @if($isPaid)
                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success bg-opacity-10 text-success" style="width:84px;height:84px;font-size:3rem;">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>
                        @elseif($isExpired)
                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-danger bg-opacity-10 text-danger" style="width:84px;height:84px;font-size:3rem;">
                                <i class="bi bi-x-circle-fill"></i>
                            </div>
                        @else
                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-info bg-opacity-10 text-info" style="width:84px;height:84px;font-size:2.6rem;">
                                <i class="bi bi-qr-code-scan"></i>
                            </div>
                        @endif
                    </div>

                    <span class="badge rounded-pill px-3 py-2 mb-3 {{ $isPaid ? 'bg-success' : ($isExpired ? 'bg-danger' : 'bg-warning text-dark') }}" id="statusBadge">
                        @if($isPaid)
                            <i class="bi bi-patch-check-fill me-1"></i> LUNAS / DIKONFIRMASI
                        @elseif($isExpired)
                            <i class="bi bi-clock-history me-1"></i> WAKTU PEMBAYARAN HABIS
                        @else
                            <i class="bi bi-hourglass-split me-1"></i> MENUNGGU PEMBAYARAN QRIS
                        @endif
                    </span>

                    <h2 class="fw-bold mb-2" id="titleSuccess">
                        @if($isPaid)
                            Pesanan Berhasil Dikonfirmasi!
                        @elseif($isExpired)
                            Waktu Pembayaran Habis
                        @else
                            Selesaikan Pembayaran QRIS
                        @endif
                    </h2>

                    <p class="text-muted mb-4" id="descSuccess">
                        @if($isPaid)
                            Terima kasih, <strong>{{ $pesanan->guest_name }}</strong>. Pesanan Anda sedang kami siapkan.
                        @elseif($isExpired)
                            Batas waktu pembayaran 60 detik telah habis. Stok produk telah dikembalikan secara otomatis.
                        @else
                            Halo <strong>{{ $pesanan->guest_name }}</strong>, silakan scan QRIS di bawah ini sebelum waktu habis.
                        @endif
                    </p>

                    {{-- RINGKASAN TAGIHAN --}}
                    <div class="p-3 p-md-4 rounded-4 border bg-light text-start mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small">No. Pesanan</span>
                            <strong class="font-monospace">{{ $pesanan->nomor }}</strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small">Metode</span>
                            <span class="fw-semibold">{{ $isQris ? 'QRIS Payment Gateway' : 'Bayar Tunai' }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                            <span class="text-muted fw-semibold">Total Tagihan</span>
                            <strong class="fs-4 text-primary">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</strong>
                        </div>
                    </div>

                    {{-- QRIS PAYMENT GATEWAY + COUNTDOWN 60 DETIK --}}
                    @if($isPendingQris)
                    <div id="qrisGatewayBox" class="mb-4">
                        <div class="p-3 rounded-4 border border-warning bg-warning bg-opacity-10 mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-semibold small text-uppercase"><i class="bi bi-stopwatch me-1"></i> Batas Waktu Pembayaran</span>
                                <span class="fs-4 fw-bold font-monospace text-danger" id="qrisCountdown">00:60</span>
                            </div>
                            <div class="progress" style="height: 8px; border-radius: 999px;">
                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-teal" id="qrisProgressBar" role="progressbar" style="width: 100%; background: linear-gradient(90deg, var(--accent-teal), var(--accent-cyan));"></div>
                            </div>
                            <small class="text-muted d-block mt-2">Pesanan otomatis dibatalkan jika belum dibayar dalam 60 detik.</small>
                        </div>

                        <div class="p-3 p-md-4 rounded-4 bg-white border shadow-sm d-inline-block mb-3" style="max-width: 340px; width: 100%;">
                            <img src="{{ asset('images/qris-pasar.png.jpeg') }}" alt="QRIS Pasar Ikan Kawali" class="img-fluid rounded-3" style="max-height: 360px; object-fit: contain;">
                            <div class="mt-2 pt-2 border-top text-dark small">
                                <div class="fw-bold">PASAR IKAN KAWALI</div>
                                <div class="text-muted" style="font-size: 0.78rem;">Scan via GoPay, OVO, DANA, ShopeePay, atau Mobile Banking</div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-3">
                            <button type="button" class="btn btn-hero-primary py-3 fs-6" id="btnConfirmQris" onclick="confirmQrisPayment()">
                                <i class="bi bi-check2-circle me-2"></i> Saya Sudah Bayar (Konfirmasi Pembayaran)
                            </button>

                            @if(session('snap_token'))
                            <button type="button" class="btn btn-outline-primary py-2" onclick="payWithSnap()" id="btnPaySnap">
                                <i class="bi bi-credit-card me-2"></i> Buka Popup Midtrans Snap
                            </button>
                            @endif

                            <button type="button" class="btn btn-outline-secondary py-2" onclick="checkPaymentStatus(true)">
                                <i class="bi bi-arrow-clockwise me-1"></i> Cek Status Pembayaran
                            </button>
                        </div>
                    </div>
                    @endif

                    {{-- RINCIAN ITEM --}}
                    @if($pesanan->details->isNotEmpty())
                    <div class="text-start mb-4">
                        <h6 class="fw-bold mb-2">Rincian Item Pesanan</h6>
                        <ul class="list-group list-group-flush border rounded-3">
                            @foreach($pesanan->details as $d)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold">{{ $d->nama_snapshot }}</div>
                                    <small class="text-muted">{{ $d->qty }} {{ $d->satuan_snapshot }} x Rp {{ number_format($d->harga_snapshot, 0, ',', '.') }}</small>
                                </div>
                                <span class="fw-bold">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="d-flex flex-wrap justify-content-center gap-2 mt-3">
                        <a href="{{ route('public.katalog') }}" class="btn btn-outline-secondary px-4">Belanja Lagi</a>
                        <a href="{{ route('public.home') }}" class="btn btn-hero-primary px-4">Kembali ke Beranda</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
@if(session('snap_token'))
<script src="{{ config('services.midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
@endif

<script>
    const orderNumber = @json($pesanan->nomor);
    const csrfToken = @json(csrf_token());
    const expiresAtMs = {{ $expiresAtMs }};
    const isPendingQris = @json($isPendingQris);
    let isFinalized = !isPendingQris;
    let countdownTimer = null;
    let pollingTimer = null;

    @if(session('snap_token'))
    function payWithSnap() {
        if (typeof snap === 'undefined' || isFinalized) return;
        snap.pay(@json(session('snap_token')), {
            onSuccess: function () {
                confirmQrisPayment(true);
            },
            onPending: function () {},
            onError: function () {
                if (window.showCenterError) {
                    window.showCenterError('Pembayaran Gagal', 'Pembayaran Midtrans gagal diproses. Silakan coba lagi atau gunakan QRIS di halaman ini.');
                }
            }
        });
    }
    @endif

    function formatTime(totalSeconds) {
        const secs = Math.max(0, totalSeconds);
        const m = String(Math.floor(secs / 60)).padStart(2, '0');
        const s = String(secs % 60).padStart(2, '0');
        return `${m}:${s}`;
    }

    function updateCountdown() {
        if (isFinalized) return;

        const remainingSeconds = Math.max(0, Math.ceil((expiresAtMs - Date.now()) / 1000));
        const countdownEl = document.getElementById('qrisCountdown');
        const progressEl = document.getElementById('qrisProgressBar');

        if (countdownEl) {
            countdownEl.textContent = formatTime(remainingSeconds);
        }

        if (progressEl) {
            const percent = Math.min(100, Math.max(0, (remainingSeconds / 60) * 100));
            progressEl.style.width = `${percent}%`;
            if (remainingSeconds <= 15) {
                progressEl.style.background = '#EF4444';
            } else if (remainingSeconds <= 30) {
                progressEl.style.background = '#F59E0B';
            }
        }

        if (remainingSeconds <= 0) {
            handleTimeoutExpired();
        }
    }

    function handleTimeoutExpired() {
        if (isFinalized) return;
        isFinalized = true;
        clearTimers();

        if (window.showLoading) window.showLoading('MEMPERBARUI STATUS PEMBAYARAN...');

        fetch(@json(route('public.checkout.expire', $pesanan->nomor)), {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .finally(() => {
            if (window.hideLoading) window.hideLoading();
            renderExpiredUI();
            if (window.showCenterError) {
                window.showCenterError('Waktu Pembayaran Habis', 'Batas waktu QRIS 60 detik telah berakhir. Silakan buat pesanan baru.');
            }
        });
    }

    function confirmQrisPayment(silentIfSnap = false) {
        if (isFinalized) return;

        const btn = document.getElementById('btnConfirmQris');
        if (btn) btn.disabled = true;
        if (window.showLoading) window.showLoading('MEMVERIFIKASI PEMBAYARAN QRIS...');

        fetch(@json(route('public.checkout.confirm_qris', $pesanan->nomor)), {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(async res => {
            const data = await res.json();
            if (window.hideLoading) window.hideLoading();

            if (res.ok && data.success) {
                isFinalized = true;
                clearTimers();
                renderPaidUI();
                if (window.showCenterSuccess) {
                    window.showCenterSuccess('Pembayaran Berhasil!', data.message || 'Pembayaran QRIS telah terverifikasi.');
                }
                return;
            }

            if (data.status === 'expired') {
                isFinalized = true;
                clearTimers();
                renderExpiredUI();
            } else if (btn) {
                btn.disabled = false;
            }

            if (window.showCenterError) {
                window.showCenterError('Pembayaran Belum Berhasil', data.message || 'Tidak dapat mengonfirmasi pembayaran.');
            }
        })
        .catch(() => {
            if (window.hideLoading) window.hideLoading();
            if (btn) btn.disabled = false;
            if (!silentIfSnap && window.showCenterError) {
                window.showCenterError('Terjadi Kesalahan', 'Gagal menghubungi server. Silakan coba lagi.');
            }
        });
    }

    function checkPaymentStatus(manual = false) {
        if (isFinalized) return;
        if (manual && window.showLoading) window.showLoading('MENGECEK STATUS PEMBAYARAN...');

        fetch(@json(route('public.checkout.status', $pesanan->nomor)), {
            headers: { 'Accept': 'application/json' }
        })
        .then(res => res.json())
        .then(data => {
            if (manual && window.hideLoading) window.hideLoading();

            if (data.status === 'confirmed' || data.status === 'processing' || data.status === 'completed') {
                isFinalized = true;
                clearTimers();
                renderPaidUI();
                if (window.showCenterSuccess) {
                    window.showCenterSuccess('Pembayaran Berhasil!', 'Pembayaran QRIS Anda telah diterima.');
                }
            } else if (data.status === 'expired' || data.status === 'cancelled') {
                isFinalized = true;
                clearTimers();
                renderExpiredUI();
            } else if (manual && window.showCenterError) {
                window.showCenterError('Belum Dibayar', 'Pembayaran masih menunggu konfirmasi.');
            }
        })
        .catch(() => {
            if (manual && window.hideLoading) window.hideLoading();
        });
    }

    function renderPaidUI() {
        if (typeof snap !== 'undefined') {
            try { snap.hide(); } catch (e) {}
        }
        const gatewayBox = document.getElementById('qrisGatewayBox');
        if (gatewayBox) gatewayBox.style.display = 'none';

        const icon = document.getElementById('iconSuccess');
        if (icon) {
            icon.innerHTML = '<div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success bg-opacity-10 text-success" style="width:84px;height:84px;font-size:3rem;"><i class="bi bi-check-circle-fill"></i></div>';
        }
        const badge = document.getElementById('statusBadge');
        if (badge) {
            badge.className = 'badge rounded-pill px-3 py-2 mb-3 bg-success';
            badge.innerHTML = '<i class="bi bi-patch-check-fill me-1"></i> LUNAS / DIKONFIRMASI';
        }
        const title = document.getElementById('titleSuccess');
        if (title) title.textContent = 'Pembayaran Berhasil!';
        const desc = document.getElementById('descSuccess');
        if (desc) desc.textContent = 'Terima kasih, pembayaran QRIS Anda telah diterima dan pesanan sedang disiapkan.';
    }

    function renderExpiredUI() {
        if (typeof snap !== 'undefined') {
            try { snap.hide(); } catch (e) {}
        }
        const gatewayBox = document.getElementById('qrisGatewayBox');
        if (gatewayBox) gatewayBox.style.display = 'none';

        const icon = document.getElementById('iconSuccess');
        if (icon) {
            icon.innerHTML = '<div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-danger bg-opacity-10 text-danger" style="width:84px;height:84px;font-size:3rem;"><i class="bi bi-x-circle-fill"></i></div>';
        }
        const badge = document.getElementById('statusBadge');
        if (badge) {
            badge.className = 'badge rounded-pill px-3 py-2 mb-3 bg-danger';
            badge.innerHTML = '<i class="bi bi-clock-history me-1"></i> WAKTU PEMBAYARAN HABIS';
        }
        const title = document.getElementById('titleSuccess');
        if (title) title.textContent = 'Waktu Pembayaran Habis';
        const desc = document.getElementById('descSuccess');
        if (desc) desc.textContent = 'Batas waktu pembayaran 60 detik telah habis. Stok produk telah dikembalikan secara otomatis.';
    }

    function clearTimers() {
        if (countdownTimer) clearInterval(countdownTimer);
        if (pollingTimer) clearInterval(pollingTimer);
    }

    document.addEventListener('DOMContentLoaded', function () {
        if (isPendingQris) {
            updateCountdown();
            countdownTimer = setInterval(updateCountdown, 1000);
            pollingTimer = setInterval(() => checkPaymentStatus(false), 3000);
        }
    });
</script>
@endpush
