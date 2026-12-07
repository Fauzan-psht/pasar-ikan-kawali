@extends('layouts.dashboard')

@section('title', 'POS Kasir')
@section('page_title', 'Point of Sale (POS)')

    @push('styles')
    <style>
        .pos-container { display: flex; align-items: flex-start; gap: 1rem; min-height: calc(100vh - 120px); color-scheme: light dark; min-width: 0; }
        .pos-products { flex: 1; min-width: 0; max-height: calc(100vh - 120px); overflow-y: auto; }
        .pos-cart { width: 400px; flex: 0 0 400px; min-height: calc(100vh - 120px); background: var(--gray-0, #fff); border-radius: 14px; border: 1px solid var(--gray-200); display: flex; flex-direction: column; }
        .pos-cart-head { background: var(--gray-0, #fff); border-bottom: 1px solid var(--gray-200); border-radius: 14px 14px 0 0; }
        .pos-search-input:focus,
        .pos-customer-input:focus,
        .pos-cart .form-control:focus,
        .disc-tipe-select:focus,
        .disc-value-input:focus { border-color: var(--primary-500); box-shadow: 0 0 0 3px rgba(46, 134, 222, 0.14); }
        .pos-customer-search { position: relative; }
        .pos-customer-results {
            position: absolute; top: calc(100% + 6px); left: 0; right: 0; z-index: 20;
            max-height: 240px; overflow-y: auto; padding: 0.35rem;
            border: 1px solid var(--gray-200); border-radius: 10px;
            background: var(--gray-0, #fff); box-shadow: 0 12px 28px rgba(15, 23, 42, 0.14);
        }
        .pos-customer-results[hidden] { display: none; }
        .pos-customer-result {
            display: flex; width: 100%; flex-direction: column; gap: 2px; padding: 0.6rem 0.7rem;
            border: 0; border-radius: 7px; background: transparent; color: inherit; text-align: left;
        }
        .pos-customer-result:hover,
        .pos-customer-result:focus { background: var(--gray-50); outline: none; }
        .pos-customer-result small { color: var(--gray-700); }
        .pos-customer-empty { padding: 0.7rem; color: var(--gray-700); font-size: 0.85rem; }
        .product-card { cursor: pointer; transition: 0.2s; }
        .product-card:hover { transform: translateY(-3px); box-shadow: 0 4px 12px rgba(0,0,0,0.1); border-color: var(--primary-500) !important; }
        .product-card:focus-visible { outline: 3px solid rgba(46, 134, 222, 0.35); outline-offset: 2px; }
        .cart-items { flex: 1 1 0; min-height: 160px; overflow-y: auto; padding: 0.5rem 1rem 0; }
        .cart-summary { padding: 1rem; background: var(--gray-50); border-top: 1px solid var(--gray-200); border-radius: 0 0 14px 14px; }
        .total-row { display: flex; justify-content: space-between; font-size: 1.2rem; font-weight: 800; color: var(--primary-900); margin-bottom: 1rem; }
        .cart-table { width: 100%; table-layout: fixed; border-collapse: collapse; font-size: 0.82rem; }
        .cart-table th {
            position: sticky; top: 0; z-index: 1;
            background: var(--gray-50);
            color: var(--gray-700);
            font-size: 0.7rem; letter-spacing: 0.04em; text-transform: uppercase; font-weight: 700;
            padding: 0.4rem 0.25rem; border-bottom: 1px solid var(--gray-200);
            text-align: center;
        }
        .cart-table th.col-produk { text-align: left; }
        .cart-table td { padding: 0.45rem 0.25rem; border-bottom: 1px dashed var(--gray-200); vertical-align: middle; text-align: center; }
        .cart-table td.col-produk { text-align: left; }
        .cart-table .col-produk { width: 31%; }
        .cart-table .col-qty { width: 30%; }
        .cart-table .col-harga { width: 32%; }
        .cart-table .col-aksi { width: 7%; }
        .cart-table .cart-name { font-weight: 700; display: block; overflow-wrap: anywhere; }
        .cart-table .cart-unit { display: block; font-size: 0.72rem; line-height: 1.4; color: var(--gray-700); }
        .cart-table .cart-disc { display: block; color: #d97706; }
        .cart-table .cart-sub { font-weight: 700; color: var(--primary-600); white-space: nowrap; }
        .cart-qty { display: inline-flex; max-width: 100%; align-items: center; gap: 2px; }
        .cart-qty button {
            flex: 0 0 25px; width: 25px; height: 28px; padding: 0; line-height: 1;
            display: inline-flex; align-items: center; justify-content: center;
            border-radius: 7px; border: 1px solid var(--gray-200);
            background: var(--gray-0, #fff); color: inherit; font-size: 0.85rem; transition: background-color 0.15s ease, border-color 0.15s ease;
        }
        .cart-qty button:hover { border-color: var(--primary-500); background: rgba(46, 134, 222, 0.08); }
        .cart-qty input {
            flex: 1 1 32px; min-width: 28px; width: 34px; height: 28px; padding: 0 2px; text-align: center; font-size: 0.8rem;
            border: 1px solid var(--gray-200); border-radius: 6px; background: var(--gray-0, #fff); color: inherit;
        }
        .btn-cart-del {
            display: inline-flex; width: 26px; height: 26px; align-items: center; justify-content: center;
            border: 0; border-radius: 7px; background: rgba(239, 68, 68, 0.08); color: #dc2626;
            font-size: 0.8rem; padding: 0; transition: background-color 0.15s ease, color 0.15s ease;
        }
        .btn-cart-del:hover { background: #dc2626; color: #fff; }
        .disc-input-group { display: flex; min-width: 0; gap: 3px; align-items: center; }
        .disc-tipe-select { width: 48px; min-width: 0; font-size: 0.72rem; padding: 4px 2px; border-radius: 6px; border: 1px solid var(--gray-200); background: var(--gray-0, #fff); color: inherit; }
        .disc-value-input { flex: 1; width: 1%; min-width: 0; font-size: 0.78rem; padding: 4px 3px; border-radius: 6px; border: 1px solid var(--gray-200); background: var(--gray-0, #fff); color: inherit; }
        .pos-checkout-button { min-height: 52px; border-radius: 10px; transition: transform 0.15s ease, box-shadow 0.15s ease; }
        .pos-checkout-button:not(:disabled):hover { transform: translateY(-1px); box-shadow: 0 8px 18px rgba(46, 134, 222, 0.25); }
        .pos-checkout-button:disabled { cursor: not-allowed; opacity: 0.6; }
        .pos-qris-confirm-popup { border-radius: 20px !important; padding: 1.5rem !important; }
        .pos-qris-confirm-title { color: var(--primary-900) !important; font-size: 1.4rem !important; }
        .pos-qris-confirm-content { color: var(--gray-700) !important; }
        .pos-qris-confirm-icon {
            width: 58px !important; height: 58px !important; margin: 1rem auto 0.8rem !important;
            border: 0 !important; border-radius: 18px !important;
            background: rgba(20, 184, 166, 0.12) !important; color: #0f9f92 !important; font-size: 1.6rem !important;
        }
        .pos-qris-confirm-amount {
            margin-top: 1rem; padding: 0.9rem 1rem; border: 1px solid var(--gray-200);
            border-radius: 12px; background: var(--gray-50);
        }
        .pos-qris-confirm-amount small { display: block; color: var(--gray-700); font-size: 0.78rem; }
        .pos-qris-confirm-amount strong { display: block; margin-top: 0.2rem; color: var(--primary-700); font-size: 1.55rem; }
        .pos-qris-confirm-actions { gap: 0.65rem; }
        .pos-qris-confirm-button,
        .pos-qris-cancel-button { min-height: 44px; padding: 0.65rem 1rem !important; border-radius: 10px !important; font-weight: 700 !important; }
        .hide-number-spin::-webkit-inner-spin-button,
        .hide-number-spin::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
        .hide-number-spin { -moz-appearance: textfield; appearance: textfield; }
        @media (max-width: 900px) {
            .pos-container { height: auto; min-height: calc(100vh - 120px); flex-direction: column; }
            .pos-products { max-height: none; overflow: visible; }
            .pos-cart { width: 100%; min-height: 420px; flex-basis: auto; }
        }

        /* ===== MODE GELAP ===== */
        [data-theme="dark"] {
            --gray-0: #111827;
            --gray-50: #1e293b;
            --gray-200: #334155;
            --gray-700: #cbd5e1;
            --primary-900: #e2e8f0;
        }
        [data-theme="dark"] .pos-cart,
        [data-theme="dark"] .pos-cart-head { background: #111827 !important; border-color: #334155 !important; }
        [data-theme="dark"] .pos-cart-head h5 { color: #f1f5f9; }
        [data-theme="dark"] .cart-summary { background: #1e293b !important; border-color: #334155 !important; }
        [data-theme="dark"] .pos-customer-results { background: #111827; border-color: #334155; }
        [data-theme="dark"] .pos-customer-result:hover,
        [data-theme="dark"] .pos-customer-result:focus { background: #1e293b; }
        [data-theme="dark"] .pos-qris-confirm-popup { background: #111827 !important; }
        [data-theme="dark"] .pos-qris-confirm-title { color: #f1f5f9 !important; }
        [data-theme="dark"] .pos-qris-confirm-content { color: #cbd5e1 !important; }
        [data-theme="dark"] .pos-qris-confirm-amount { background: #1e293b; border-color: #334155; }
        [data-theme="dark"] .pos-qris-confirm-amount small { color: #94a3b8; }
        [data-theme="dark"] .pos-qris-confirm-amount strong { color: #60a5fa; }
        [data-theme="dark"] .cart-table th { background: #1e293b !important; color: #94a3b8 !important; border-color: #334155 !important; }
        [data-theme="dark"] .cart-table td { border-color: #334155 !important; }
        [data-theme="dark"] .cart-table .cart-unit { color: #94a3b8 !important; }
        [data-theme="dark"] .cart-table .cart-sub { color: #60a5fa !important; }
        [data-theme="dark"] .cart-qty button,
        [data-theme="dark"] .cart-qty input,
        [data-theme="dark"] .disc-tipe-select,
        [data-theme="dark"] .disc-value-input { background: #0b1220 !important; border-color: #334155 !important; color: #f1f5f9 !important; }
        [data-theme="dark"] .total-row { color: #f1f5f9 !important; }
        [data-theme="dark"] .product-card { background: #111827 !important; border-color: #334155 !important; }
        [data-theme="dark"] .product-card .card-body { color: #f1f5f9; }
        [data-theme="dark"] .product-card:hover { box-shadow: 0 6px 18px rgba(0,0,0,0.5); }
        [data-theme="dark"] .pos-empty-img { background: #1e293b !important; }
    </style>
    @endpush

@section('content')
<div class="pos-container">
    <!-- KIRI: Daftar Produk -->
    <div class="pos-products">
        <div class="mb-3 d-flex gap-2 align-items-center">
            <input type="search" id="searchProduct" class="form-control form-control-lg pos-search-input" placeholder="Cari nama produk (real-time)..." aria-label="Cari produk">
            <span class="text-muted small text-nowrap" id="searchCount"></span>
        </div>
        <div class="text-muted small mb-2" id="searchEmpty" style="display:none;"><i class="bi bi-search me-1"></i> Produk tidak ditemukan</div>
        <div class="row g-2" id="productList">
            @foreach($produks as $p)
            @php($isBenihKg = $p->satuan === 'ekor' && (float) $p->harga_jual_kg > 0)
            @php($hargaAsliUtama = (float) $p->harga_jual)
            @php($hargaAsliKg = $p->hargaPerKg())
            @php($modal = [
                'id' => $p->id,
                'nama' => $p->nama,
                'satuan' => $p->satuan,
                'stok' => (float) $p->stok,
                'tipe' => $p->tipe_produk,
                'harga' => $hargaAsliUtama,
                'hargaAsli' => $hargaAsliUtama,
                'hargaKg' => $hargaAsliKg,
                'hargaAsliKg' => round($hargaAsliKg, 2),
                'punyaHargaKg' => $isBenihKg,
            ])
            <div class="col-6 col-sm-4 col-xxl-3 product-item" data-name="{{ strtolower($p->nama) }}" data-kategori="{{ strtolower($p->kategori->nama ?? '') }}">
                <div class="card h-100 product-card border" role="button" tabindex="0" aria-label="Tambah {{ $p->nama }} ke keranjang" data-produk='@json($modal)'>
                    @if($p->foto)
                        <img src="{{ asset('storage/'.$p->foto) }}" class="card-img-top" style="height: 100px; object-fit: cover;">
                    @else
                        <div class="bg-light pos-empty-img d-flex align-items-center justify-content-center" style="height: 100px;"><i class="bi bi-fish fs-1 text-muted"></i></div>
                    @endif
                    <div class="card-body p-2">
                        <div class="fw-bold text-truncate" style="font-size: 0.9rem;">{{ $p->nama }}</div>
                        <div class="text-primary fw-bold" style="font-size: 0.85rem;">
                            Rp {{ number_format($p->harga_jual, 0, ',', '.') }} <span class="text-muted fw-normal">/{{ $p->satuan }}</span>
                        </div>
                        @if($isBenihKg)
                            <div class="text-primary fw-semibold" style="font-size: 0.75rem;">Rp {{ number_format($p->hargaPerKg(), 0, ',', '.') }} /kg</div>
                        @endif
                        <div class="text-muted" style="font-size: 0.75rem;">Stok: {{ $p->stok_format }} {{ $p->satuan }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- KANAN: Keranjang -->
    <div class="pos-cart">
        <div class="p-3 border-bottom pos-cart-head">
            <h5 class="m-0 fw-bold mb-3"><i class="bi bi-cart3 me-2"></i> Keranjang</h5>

            <div class="pos-customer-search">
                <label class="form-label small fw-semibold mb-1" for="inputPelanggan">Pelanggan <span class="text-muted fw-normal">(opsional)</span></label>
                <div class="input-group">
                    <span class="input-group-text bg-transparent"><i class="bi bi-search" aria-hidden="true"></i></span>
                    <input type="search" id="inputPelanggan" class="form-control pos-customer-input" placeholder="Cari nama atau nomor telepon..." autocomplete="off" aria-autocomplete="list" aria-controls="pelangganResults" aria-expanded="false">
                    <button type="button" class="btn btn-outline-secondary" id="clearPelanggan" aria-label="Hapus pilihan pelanggan" title="Hapus pilihan" hidden>
                        <i class="bi bi-x-lg" aria-hidden="true"></i>
                    </button>
                </div>
                <input type="hidden" id="selectedPelangganId">
                <div class="pos-customer-results" id="pelangganResults" role="listbox" aria-label="Hasil pencarian pelanggan" hidden>
                @foreach($pelanggans as $p)
                    <button type="button" class="pos-customer-result" role="option" data-id="{{ $p->id }}" data-search="{{ $p->nama }} {{ $p->telepon }}">
                        <span class="fw-semibold">{{ $p->nama }}</span>
                        <small>{{ $p->telepon ?: 'Tanpa nomor telepon' }}</small>
                    </button>
                @endforeach
                    <div class="pos-customer-empty" id="pelangganNoResults" hidden>Pelanggan tidak ditemukan.</div>
                </div>
                <small class="text-muted d-block mt-1" id="pelangganHint">Biarkan kosong untuk transaksi pelanggan umum.</small>
            </div>
        </div>

        <div class="cart-items" id="cartItems">
            <div class="text-center text-muted mt-5" id="emptyCart">
                <i class="bi bi-basket fs-1 d-block mb-2"></i>
                Keranjang masih kosong
            </div>
            <!-- Item akan dirender oleh JS -->
        </div>

        <div class="cart-summary">
            <div class="mb-3">
                <label class="fw-semibold small" for="inputCatatan">Catatan transaksi</label>
                <textarea class="form-control form-control-sm" id="inputCatatan" rows="2" maxlength="2000" placeholder="Catatan tambahan (opsional)"></textarea>
            </div>
            <div class="d-flex justify-content-between small mb-1">
                <span class="text-muted">Total Diskon</span>
                <span class="text-warning fw-bold" id="totalDiskonText">Rp 0</span>
            </div>
            <div class="total-row">
                <span>Total</span>
                <span id="totalText">Rp 0</span>
            </div>

            <div class="mb-3" id="cashInputDiv">
                <label class="fw-semibold small" for="inputBayar">Uang Diterima (Rp)</label>
                <input type="text" class="form-control" id="inputBayar" placeholder="Masukkan uang diterima" inputmode="numeric" autocomplete="off">
            </div>
            <div class="mb-3">
                <span class="fw-semibold small d-block mb-2">Metode Pembayaran</span>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="paymentMethod" id="payTunai" value="tunai" checked>
                    <label class="form-check-label" for="payTunai">Tunai</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="paymentMethod" id="payQris" value="qris">
                    <label class="form-check-label" for="payQris">QRIS</label>
                </div>
                <small class="form-text text-muted d-block mt-1" id="qrisPaymentHint" hidden>
                    Pastikan pembayaran sudah berhasil diterima di aplikasi merchant sebelum transaksi diproses.
                </small>
            </div>
            <div class="d-flex justify-content-between mb-3 text-muted small fw-bold">
                <span id="kembalianLabel">Kembalian:</span>
                <span id="kembalianText">Rp 0</span>
            </div>

            <button class="btn btn-primary-custom pos-checkout-button w-100 px-3 py-2 fs-5" id="btnCheckout" onclick="processCheckout()" disabled>
                <i class="bi bi-check-circle me-2"></i> Proses Transaksi
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let cart = [];

    // Baris keranjang memakai kunci unik: produk + satuan (kg/ekor).
    const cartKey = item => `${item.id}_${item.satuan}`;
    const findItem = key => cart.find(i => cartKey(i) === key);

    function formatQty(qty) {
        return new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 }).format(qty);
    }

    // Hitung harga satuan setelah diskon per item (bukan dari total belanja).
    function hargaSetelahDiskon(item) {
        const nilai = parseFloat(item.diskonNilai) || 0;
        let harga = item.hargaAsli;
        if (nilai > 0) {
            harga = item.diskonTipe === 'nominal'
                ? item.hargaAsli - nilai
                : item.hargaAsli - (item.hargaAsli * Math.min(100, nilai) / 100);
        }
        return Math.max(0, Math.round(harga));
    }

    function subtotalItem(item) {
        return hargaSetelahDiskon(item) * item.qty;
    }

    function cartTotal() {
        return cart.reduce((sum, item) => sum + subtotalItem(item), 0);
    }

    function cartDiskon() {
        return cart.reduce((sum, item) => sum + Math.max(0, item.hargaAsli - hargaSetelahDiskon(item)) * item.qty, 0);
    }

    (function setupPelangganSearch() {
        const input = document.getElementById('inputPelanggan');
        const selectedId = document.getElementById('selectedPelangganId');
        const results = document.getElementById('pelangganResults');
        const noResults = document.getElementById('pelangganNoResults');
        const clearButton = document.getElementById('clearPelanggan');
        const hint = document.getElementById('pelangganHint');
        const options = Array.from(results.querySelectorAll('.pos-customer-result'));

        const closeResults = () => {
            results.hidden = true;
            input.setAttribute('aria-expanded', 'false');
        };

        const searchCustomers = () => {
            const query = input.value.trim().toLocaleLowerCase('id-ID');
            selectedId.value = '';
            clearButton.hidden = query.length === 0;
            hint.textContent = query ? 'Pilih pelanggan dari hasil pencarian.' : 'Biarkan kosong untuk transaksi pelanggan umum.';

            if (!query) {
                closeResults();
                return;
            }

            let visible = 0;
            options.forEach(option => {
                const matches = option.dataset.search.toLocaleLowerCase('id-ID').includes(query);
                option.hidden = !matches;
                if (matches) visible++;
            });

            noResults.hidden = visible > 0;
            results.hidden = false;
            input.setAttribute('aria-expanded', 'true');
        };

        input.addEventListener('input', searchCustomers);
        input.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                closeResults();
                input.blur();
            } else if (event.key === 'Enter' && !results.hidden) {
                const firstMatch = options.find(option => !option.hidden);
                if (firstMatch) {
                    event.preventDefault();
                    firstMatch.click();
                }
            }
        });

        results.addEventListener('click', event => {
            const option = event.target.closest('.pos-customer-result');
            if (!option) return;

            selectedId.value = option.dataset.id;
            input.value = `${option.querySelector('.fw-semibold').textContent} — ${option.querySelector('small').textContent}`;
            clearButton.hidden = false;
            hint.textContent = 'Pelanggan dipilih.';
            closeResults();
        });

        clearButton.addEventListener('click', () => {
            clearCustomerSelection();
            input.focus();
        });

        document.addEventListener('click', event => {
            if (!event.target.closest('.pos-customer-search')) closeResults();
        });
    })();

    function clearCustomerSelection() {
        const input = document.getElementById('inputPelanggan');
        const results = document.getElementById('pelangganResults');

        document.getElementById('selectedPelangganId').value = '';
        input.value = '';
        input.setAttribute('aria-expanded', 'false');
        document.getElementById('clearPelanggan').hidden = true;
        document.getElementById('pelangganHint').textContent = 'Biarkan kosong untuk transaksi pelanggan umum.';
        document.getElementById('pelangganNoResults').hidden = true;
        results.hidden = true;
        results.querySelectorAll('.pos-customer-result').forEach(option => {
            option.hidden = false;
        });
    }

    document.getElementById('productList').addEventListener('click', function(event) {
        const card = event.target.closest('.product-card');
        if (card && this.contains(card)) {
            addToCartFromCard(card);
        }
    });

    document.getElementById('productList').addEventListener('keydown', function(event) {
        const card = event.target.closest('.product-card');
        if (card && (event.key === 'Enter' || event.key === ' ')) {
            event.preventDefault();
            addToCartFromCard(card);
        }
    });

    // Tambah produk dari kartu (satuan default produk).
    function addToCartFromCard(el) {
        const p = JSON.parse(el.dataset.produk);
        addToCart(p.id, p.nama, p.harga, p.satuan, p.stok, {
            hargaAsli: p.hargaAsli, hargaKg: p.hargaKg, hargaAsliKg: p.hargaAsliKg, punyaHargaKg: p.punyaHargaKg,
        });
    }

    // Fungsi Tambah ke Keranjang
    function addToCart(id, nama, harga, satuan, maxStok, extra = {}) {
        const key = `${id}_${satuan}`;
        const existing = findItem(key);

        if (existing) {
            if (existing.qty + 1 > maxStok) {
                alert('Stok tidak mencukupi!');
                return;
            }
            existing.qty += 1;
        } else {
            cart.push({
                key,
                id,
                nama,
                satuan,
                qty: 1,
                maxStok,
                hargaAsli: extra.hargaAsli ?? harga,
                hargaAsliKg: extra.hargaAsliKg ?? harga,
                hargaUtama: extra.hargaAsli ?? harga,
                punyaHargaKg: !!extra.punyaHargaKg,
                diskonTipe: extra.diskonTipe ?? 'persen',
                diskonNilai: extra.diskonNilai ?? 0,
                diskonUtama: extra.diskonNilai ?? 0,
                diskonKg: extra.diskonKg ?? 0,
            });
            if (maxStok < cart[cart.length - 1].qty) {
                cart[cart.length - 1].qty = maxStok;
            }
        }
        renderCart();
    }

    // Ganti satuan item (kg <-> ekor)
    function changeSatuan(key, satuan) {
        const item = findItem(key);
        if (!item) return;
        const newKey = `${item.id}_${satuan}`;
        const other = findItem(newKey);
        if (other && other !== item) {
            alert('Produk dengan satuan tersebut sudah ada di keranjang.');
            renderCart();
            return;
        }
        item.satuan = satuan;
        item.key = newKey;
        if (satuan === 'kg') {
            item.hargaAsli = item.hargaAsliKg;
            item.diskonNilai = item.diskonKg || 0;
        } else {
            item.hargaAsli = item.hargaUtama;
            item.diskonNilai = item.diskonUtama || 0;
        }
        if (satuan === 'ekor' && item.qty < 1) item.qty = 1;
        if (satuan === 'ekor') item.qty = Math.max(1, Math.round(item.qty));
        renderCart();
    }

    // Hapus dari Keranjang
    function removeFromCart(key) {
        cart = cart.filter(item => item.key !== key);
        renderCart();
    }

    // Update Qty (manual input)
    function updateQty(key, qty) {
        const item = findItem(key);
        if (!item) return;

        qty = parseFloat(qty);
        if (isNaN(qty) || qty <= 0) {
            item.qty = item.satuan === 'ekor' ? 1 : 0.1;
        } else if (qty > item.maxStok) {
            alert('Melebihi stok tersedia!');
            item.qty = item.maxStok;
        } else {
            item.qty = item.satuan === 'ekor' ? Math.round(qty) : qty;
        }
        renderCart();
    }

    function increaseQty(key) {
        const item = findItem(key);
        if (!item) return;
        const step = item.satuan === 'ekor' ? 1 : 0.5;
        if (item.qty + step > item.maxStok) {
            alert('Stok tidak mencukupi!');
            return;
        }
        item.qty = Math.round((item.qty + step) * 100) / 100;
        renderCart();
    }

    function decreaseQty(key) {
        const item = findItem(key);
        if (!item) return;
        const step = item.satuan === 'ekor' ? 1 : 0.5;
        const minimum = item.satuan === 'ekor' ? 1 : 0.1;
        if (item.qty - step < minimum) {
            removeFromCart(key);
            return;
        }
        item.qty = Math.round((item.qty - step) * 100) / 100;
        renderCart();
    }

    // Ubah diskon per item
    function setDiskonTipe(key, tipe) {
        const item = findItem(key);
        if (!item) return;
        item.diskonTipe = tipe;
        if (tipe === 'nominal') {
            // Konversi nilai persen yang ada ke Rupiah agar potongan tidak melonjak.
            const potongan = Math.max(0, item.hargaAsli - hargaSetelahDiskon(item));
            item.diskonNilai = Math.round(potongan);
        }
        if (item.satuan === 'kg') {
            item.diskonKg = item.diskonNilai;
        } else {
            item.diskonUtama = item.diskonNilai;
        }
        renderCart();
    }

    function setDiskonNilai(key, nilai) {
        const item = findItem(key);
        if (!item) return;
        let v = parseFloat(nilai) || 0;
        item.diskonNilai = Math.max(0, v);
        if (item.satuan === 'kg') {
            item.diskonKg = item.diskonNilai;
        } else {
            item.diskonUtama = item.diskonNilai;
        }
        updateTotalOnly();
    }

    function renderCart() {
        const container = document.getElementById('cartItems');
        const btnCheckout = document.getElementById('btnCheckout');
        const active = document.activeElement;
        const refocus = active && container.contains(active) && active.classList.contains('disc-value-input') ? active.dataset.key : null;

        container.innerHTML = '';

        if (cart.length === 0) {
            container.innerHTML = `<div class="text-center text-muted mt-5" id="emptyCart"><i class="bi bi-basket fs-1 d-block mb-2"></i>Keranjang masih kosong</div>`;
            btnCheckout.disabled = true;
            updateTotalOnly();
            return;
        }

        let rows = `
            <table class="cart-table">
                <thead>
                    <tr>
                        <th class="col-produk">Produk</th>
                        <th class="col-qty">Qty</th>
                        <th class="col-harga">Harga / Diskon</th>
                        <th class="col-aksi"></th>
                    </tr>
                </thead>
                <tbody>`;

        cart.forEach(item => {
            const hargaFinal = hargaSetelahDiskon(item);
            const adaDiskon = hargaFinal < item.hargaAsli;
            const satuanOption = item.punyaHargaKg
                ? `<div class="mt-1">
                       <select class="disc-tipe-select" title="Satuan" onchange="changeSatuan('${item.key}', this.value)">
                           <option value="ekor" ${item.satuan === 'ekor' ? 'selected' : ''}>ekor</option>
                           <option value="kg" ${item.satuan === 'kg' ? 'selected' : ''}>kg</option>
                       </select>
                   </div>`
                : '';

            rows += `
                <tr>
                    <td class="col-produk">
                        <span class="cart-name">${item.nama}</span>
                        <span class="cart-unit">
                            Rp ${formatRupiah(item.hargaAsli)} /${item.satuan}
                            ${adaDiskon ? `<span class="cart-disc">&rarr; Rp ${formatRupiah(hargaFinal)}</span>` : ''}
                        </span>
                        ${satuanOption}
                    </td>
                    <td class="col-qty">
                        <div class="cart-qty">
                            <button type="button" onclick="decreaseQty('${item.key}')">&minus;</button>
                            <input type="number" class="hide-number-spin" value="${item.qty}" min="${item.satuan === 'ekor' ? 1 : 0.1}" max="${item.maxStok}" step="${item.satuan === 'ekor' ? 1 : 0.1}" onchange="updateQty('${item.key}', this.value)">
                            <button type="button" onclick="increaseQty('${item.key}')">+</button>
                        </div>
                        <span class="cart-unit">${item.satuan}</span>
                    </td>
                    <td class="col-harga">
                        <div class="disc-input-group">
                            <select class="disc-tipe-select" onchange="setDiskonTipe('${item.key}', this.value)" title="Tipe diskon per ${item.satuan}">
                                <option value="persen" ${item.diskonTipe === 'persen' ? 'selected' : ''}>%</option>
                                <option value="nominal" ${item.diskonTipe === 'nominal' ? 'selected' : ''}>Rp</option>
                            </select>
                            <input type="number" class="disc-value-input hide-number-spin" data-key="${item.key}" value="${item.diskonNilai || ''}" min="0" step="any" placeholder="diskon" oninput="setDiskonNilai('${item.key}', this.value)">
                        </div>
                        <div class="cart-sub mt-1">Rp ${formatRupiah(subtotalItem(item))}</div>
                    </td>
                    <td class="col-aksi">
                        <button type="button" class="btn-cart-del" onclick="removeFromCart('${item.key}')" title="Hapus"><i class="bi bi-x-lg"></i></button>
                    </td>
                </tr>`;
        });

        rows += '</tbody></table>';
        container.innerHTML = rows;
        btnCheckout.disabled = false;

        // Kembalikan fokus ke input diskon yang sedang diketik setelah render ulang.
        if (refocus) {
            const el = container.querySelector(`.disc-value-input[data-key="${CSS.escape(refocus)}"]`);
            if (el) {
                el.focus();
                el.setSelectionRange(el.value.length, el.value.length);
            }
        }
        updateTotalOnly();
    }

    function updateTotalOnly() {
        document.getElementById('totalText').innerText = 'Rp ' + formatRupiah(cartTotal());
        document.getElementById('totalDiskonText').innerText = 'Rp ' + formatRupiah(cartDiskon());
        hitungKembalian();
    }

    // Toggle cash input based on payment method
    document.querySelectorAll('input[name="paymentMethod"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const cashDiv = document.getElementById('cashInputDiv');
            const qrisHint = document.getElementById('qrisPaymentHint');
            const checkoutButton = document.getElementById('btnCheckout');
            if (this.value === 'tunai') {
                cashDiv.style.display = 'block';
                qrisHint.hidden = true;
            } else {
                cashDiv.style.display = 'none';
                qrisHint.hidden = false;
                const bayarInput = document.getElementById('inputBayar');
                if (bayarInput) bayarInput.value = '';
            }
            checkoutButton.innerHTML = checkoutButtonLabel();
            hitungKembalian();
        });
    });

    function hitungKembalian() {
        const total = cartTotal();
        const bayar = parseRupiah(document.getElementById('inputBayar').value);
        const kembali = bayar - total;
        const kembalianText = document.getElementById('kembalianText');
        const kembalianLabel = document.getElementById('kembalianLabel');
        const paymentMethod = document.querySelector('input[name="paymentMethod"]:checked').value;

        if (total <= 0) {
            kembalianLabel.innerText = 'Kembalian:';
            kembalianText.innerText = 'Rp 0';
            kembalianText.classList.remove('text-danger');
            kembalianText.classList.remove('text-success');
            return;
        }

        if (paymentMethod === 'qris') {
            kembalianLabel.innerText = 'Pembayaran QRIS:';
            kembalianText.innerText = 'Rp ' + formatRupiah(total);
            kembalianText.classList.remove('text-danger');
            kembalianText.classList.remove('text-success');
            kembalianText.classList.add('text-primary');
            return;
        }

        kembalianText.classList.remove('text-primary');
        if (total > 0 && kembali < 0) {
            kembalianLabel.innerText = 'Kekurangan:';
            kembalianText.innerText = 'Rp ' + formatRupiah(Math.abs(kembali));
            kembalianText.classList.add('text-danger');
            kembalianText.classList.remove('text-success');
        } else {
            kembalianLabel.innerText = 'Kembalian:';
            kembalianText.innerText = 'Rp ' + formatRupiah(kembali);
            kembalianText.classList.remove('text-danger');
            kembalianText.classList.add('text-success');
        }
    }

    function parseRupiah(value) {
        const digits = String(value || '').replace(/\D/g, '');
        return digits ? parseInt(digits, 10) : 0;
    }

    document.getElementById('inputBayar').addEventListener('input', function() {
        const amount = parseRupiah(this.value);
        this.value = this.value.replace(/\D/g, '') ? formatRupiah(amount) : '';
        hitungKembalian();
    });

    // Format Rupiah
    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(Math.round(angka || 0));
    }

    function checkoutButtonLabel() {
        return document.querySelector('input[name="paymentMethod"]:checked').value === 'qris'
            ? '<i class="bi bi-qr-code me-2"></i> Konfirmasi QRIS & Proses'
            : '<i class="bi bi-check-circle me-2"></i> Proses Transaksi';
    }

    async function confirmQrisPayment(total) {
        const amount = formatRupiah(total);
        const message = `Pastikan pembayaran QRIS sebesar Rp ${amount} sudah berhasil diterima di aplikasi merchant.`;

        if (!window.Swal) {
            return window.confirm(message);
        }

        const result = await window.Swal.fire({
            title: 'Konfirmasi Pembayaran QRIS',
            html: `
                <p class="mb-0">Pastikan dana sudah masuk ke aplikasi merchant sebelum transaksi dicatat.</p>
                <div class="pos-qris-confirm-amount">
                    <small>Total yang dikonfirmasi</small>
                    <strong>Rp ${amount}</strong>
                </div>
            `,
            icon: 'info',
            iconHtml: '<i class="bi bi-qr-code" aria-hidden="true"></i>',
            showCancelButton: true,
            reverseButtons: true,
            focusCancel: true,
            confirmButtonText: '<i class="bi bi-check-circle me-1"></i> Ya, sudah diterima',
            cancelButtonText: 'Periksa lagi',
            buttonsStyling: false,
            customClass: {
                popup: 'pos-qris-confirm-popup',
                icon: 'pos-qris-confirm-icon',
                title: 'pos-qris-confirm-title',
                htmlContainer: 'pos-qris-confirm-content',
                actions: 'pos-qris-confirm-actions',
                confirmButton: 'btn btn-primary-custom pos-qris-confirm-button',
                cancelButton: 'btn btn-outline-secondary pos-qris-cancel-button',
            },
        });

        return result.isConfirmed;
    }

    function clearCompletedSale() {
        cart = [];
        document.getElementById('inputCatatan').value = '';
        document.getElementById('inputBayar').value = '';
        clearCustomerSelection();

        const cashPayment = document.getElementById('payTunai');
        cashPayment.checked = true;
        cashPayment.dispatchEvent(new Event('change', { bubbles: true }));

        renderCart();
        document.getElementById('btnCheckout').innerHTML = checkoutButtonLabel();
    }

    // Proses Checkout ke Backend
    async function processCheckout() {
        const total = cartTotal();
        const bayar = parseRupiah(document.getElementById('inputBayar').value);
        const paymentMethod = document.querySelector('input[name="paymentMethod"]:checked').value;

        if (paymentMethod === 'tunai' && bayar < total) {
            alert('Uang bayar kurang!');
            return;
        }

        if (paymentMethod === 'qris') {
            const confirmed = await confirmQrisPayment(total);
            if (!confirmed) return;
        }

        const btn = document.getElementById('btnCheckout');
        if (btn.disabled) return;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Memproses...';
        if (window.showLoading) window.showLoading('MEMPROSES TRANSAKSI POS...');

        const payload = cart.map(item => ({
            id: item.id,
            nama: item.nama,
            satuan: item.satuan,
            qty: item.qty,
            harga: hargaSetelahDiskon(item),
            harga_asli: item.hargaAsli,
            diskon_tipe: item.diskonTipe,
            diskon_nilai: Math.round((parseFloat(item.diskonNilai) || 0) * 10000) / 10000,
        }));

        fetch('{{ route("kasir.pos.store") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
                body: JSON.stringify({
                items: payload,
                bayar: paymentMethod === 'qris' ? total : bayar,
                pelanggan_id: document.getElementById('selectedPelangganId').value || null,
                catatan: document.getElementById('inputCatatan').value,
                payment_method: paymentMethod
            })
        })
        .then(res => res.json())
        .then(data => {
            if (window.hideLoading) window.hideLoading();
            if (data.success) {
                clearCompletedSale();
                window.location.href = data.redirect;
            } else {
                if (window.showCenterError) {
                    window.showCenterError('Transaksi Gagal', data.message);
                } else {
                    alert(data.message);
                }
                btn.disabled = false;
                btn.innerHTML = checkoutButtonLabel();
            }
        })
        .catch(err => {
            console.error(err);
            if (window.hideLoading) window.hideLoading();
            if (window.showCenterError) {
                window.showCenterError('Terjadi Kesalahan', 'Gagal menghubungi server.');
            } else {
                alert('Terjadi kesalahan sistem.');
            }
            btn.disabled = false;
            btn.innerHTML = checkoutButtonLabel();
        });
    }

    // Fitur Pencarian Real-time
    (function filterProduk() {
        const input = document.getElementById('searchProduct');
        const items = Array.from(document.querySelectorAll('.product-item'));
        const empty = document.getElementById('searchEmpty');
        const counter = document.getElementById('searchCount');

        const applyFilter = () => {
            const keywords = input.value.toLowerCase().trim().split(/\s+/).filter(Boolean);
            let visible = 0;

            items.forEach(item => {
                const haystack = item.getAttribute('data-name') + ' ' + item.getAttribute('data-kategori');
                const cocok = keywords.every(k => haystack.includes(k));
                item.style.display = cocok ? '' : 'none';
                if (cocok) visible++;
            });

            empty.style.display = visible > 0 ? 'none' : '';
            counter.textContent = keywords.length ? `${visible} produk` : '';
        };

        input.addEventListener('input', applyFilter);
        input.addEventListener('keydown', e => {
            if (e.key === 'Escape') { input.value = ''; applyFilter(); }
        });
        applyFilter();
    })();
</script>
@endpush
