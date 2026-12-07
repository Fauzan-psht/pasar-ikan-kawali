<div class="row g-3">
    <div class="col-lg-8">
        <div class="panel h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="panel-title m-0"><i class="bi bi-box-seam text-primary"></i> Daftar Barang Masuk</div>
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="addStokRow()">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Baris
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0" id="itemsTable">
                    <thead class="table-light">
                        <tr>
                            <th style="min-width: 210px;">Produk <span class="text-danger">*</span></th>
                            <th style="width: 135px;">Qty <span class="text-danger">*</span></th>
                            <th style="width: 185px;">Harga Modal <span class="text-danger">*</span></th>
                            <th style="width: 155px;" class="text-end">Subtotal</th>
                            <th style="width: 48px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="stok-item-row">
                            <td>
                                <div class="position-relative stok-produk-search-wrapper">
                                    <input type="text" class="form-control stok-produk-search" placeholder="Cari nama produk..." autocomplete="off" aria-autocomplete="list" aria-controls="stokProductSearchResults0" aria-expanded="false" required>
                                    <input type="hidden" name="items[0][produk_id]" class="stok-produk-id">
                                    <div id="stokProductSearchResults0" class="stok-produk-search-results list-group position-absolute top-100 start-0 w-100 d-none" role="listbox" style="z-index: 1060; max-height: 220px; overflow-y: auto;"></div>
                                </div>
                            </td>
                            <td>
                                <div class="input-group">
                                    <input type="number" name="items[0][qty]" class="form-control text-end stok-qty-input" required min="0.1" step="0.1" placeholder="0">
                                    <span class="input-group-text stok-satuan-label">-</span>
                                </div>
                            </td>
                            <td>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" class="form-control text-end stok-harga-display" inputmode="numeric" placeholder="0" required autocomplete="off">
                                    <input type="hidden" name="items[0][harga_modal]" class="stok-harga-value" value="">
                                </div>
                            </td>
                            <td class="text-end fw-bold text-primary stok-subtotal-text">Rp 0</td>
                            <td class="text-center"></td>
                        </tr>
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="3" class="text-end">Total Keseluruhan:</th>
                            <th class="text-end text-primary fs-6" id="stokGrandTotalText">Rp 0</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="panel h-100">
            <div class="panel-title"><i class="bi bi-info-circle text-primary"></i> Info Penerimaan</div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Supplier <span class="text-danger">*</span></label>
                <select name="supplier_id" class="form-select js-select2" required>
                    <option value="">-- Pilih Supplier --</option>
                    @foreach($suppliers as $s)
                        <option value="{{ $s->id }}" {{ old('supplier_id') == $s->id ? 'selected' : '' }}>{{ $s->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Tanggal Terima <span class="text-danger">*</span></label>
                <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Catatan (Opsional)</label>
                <textarea name="catatan" class="form-control" rows="3" placeholder="Catatan penerimaan barang...">{{ old('catatan') }}</textarea>
            </div>
            <div class="p-3 rounded-3 bg-light border d-flex justify-content-between align-items-center mb-3">
                <span class="fw-semibold text-muted small">Total Penerimaan</span>
                <span class="fw-bold fs-5 text-primary" id="stokSummaryTotal">Rp 0</span>
            </div>
            @if(!($inModal ?? false))
                <button type="submit" class="btn btn-primary-custom w-100 py-2">
                    <i class="bi bi-save me-1"></i> Simpan & Posting Stok
                </button>
            @endif
        </div>
    </div>
</div>

@php
    $stokProductData = $produks->map(fn ($produk) => [
        'id' => $produk->id,
        'nama' => $produk->nama,
        'satuan' => $produk->satuan,
        'hargaModal' => (int) $produk->harga_modal,
    ])->values();
@endphp

@once
@push('scripts')
<script>
    let stokRowCount = 1;
    const stokProducts = @json($stokProductData);

    function formatRupiahDots(angka) {
        const number = Number(angka) || 0;
        return new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(number);
    }

    function parseDigits(value) {
        const cleaned = String(value || '').replace(/\D/g, '');
        return cleaned === '' ? 0 : parseInt(cleaned, 10);
    }

    function recalculateStokRow(row) {
        if (!row) return 0;
        const qtyInput = row.querySelector('.stok-qty-input');
        const hargaValueInput = row.querySelector('.stok-harga-value');
        const subtotalEl = row.querySelector('.stok-subtotal-text');

        const qty = parseFloat(qtyInput ? qtyInput.value : 0) || 0;
        const harga = parseInt(hargaValueInput ? hargaValueInput.value : 0, 10) || 0;
        const subtotal = Math.round(qty * harga);

        if (subtotalEl) {
            subtotalEl.textContent = 'Rp ' + formatRupiahDots(subtotal);
        }
        return subtotal;
    }

    function updateStokUnit(row, satuan) {
        if (!row) return;
        const qtyInput = row.querySelector('.stok-qty-input');
        const unitLabel = row.querySelector('.stok-satuan-label');

        if (unitLabel) unitLabel.textContent = satuan || '-';
        if (qtyInput) {
            qtyInput.step = satuan === 'ekor' ? '1' : '0.1';
            qtyInput.min = satuan === 'ekor' ? '1' : '0.1';
            if (satuan === 'ekor' && qtyInput.value && !Number.isInteger(Number(qtyInput.value))) {
                qtyInput.value = Math.max(1, Math.round(Number(qtyInput.value)));
            }
        }
    }

    function addStokProductOptions(row) {
        const results = row.querySelector('.stok-produk-search-results');
        if (!results) return;

        stokProducts.forEach(product => {
            const option = document.createElement('button');
            option.type = 'button';
            option.className = 'list-group-item list-group-item-action text-start stok-produk-option';
            option.dataset.produkId = product.id;
            option.dataset.produkNama = product.nama;
            option.dataset.produkLabel = `${product.nama} (${product.satuan})`;
            option.dataset.satuan = product.satuan;
            option.dataset.hargaModal = product.hargaModal;
            option.textContent = option.dataset.produkLabel;
            option.setAttribute('role', 'option');
            results.appendChild(option);
        });

        const emptyMessage = document.createElement('div');
        emptyMessage.className = 'list-group-item text-muted small d-none stok-produk-empty';
        emptyMessage.textContent = 'Produk tidak ditemukan.';
        results.appendChild(emptyMessage);
    }

    function filterStokProducts(input) {
        const row = input.closest('.stok-item-row');
        const results = row ? row.querySelector('.stok-produk-search-results') : null;
        if (!results) return;

        const query = input.value.trim().toLowerCase();
        results.classList.toggle('d-none', query === '');
        input.setAttribute('aria-expanded', query === '' ? 'false' : 'true');

        let visibleOptions = 0;
        results.querySelectorAll('.stok-produk-option').forEach(option => {
            const matches = option.dataset.produkLabel.toLowerCase().includes(query);
            option.classList.toggle('d-none', !matches);
            if (matches) visibleOptions++;
        });
        results.querySelector('.stok-produk-empty')?.classList.toggle('d-none', visibleOptions > 0);
    }

    function recalculateStokTotals() {
        let grandTotal = 0;
        document.querySelectorAll('#itemsTable tbody tr.stok-item-row').forEach(row => {
            grandTotal += recalculateStokRow(row);
        });

        const formatted = 'Rp ' + formatRupiahDots(grandTotal);
        const grandEl = document.getElementById('stokGrandTotalText');
        const summaryEl = document.getElementById('stokSummaryTotal');
        if (grandEl) grandEl.textContent = formatted;
        if (summaryEl) summaryEl.textContent = formatted;
    }

    function addStokRow() {
        const tbody = document.querySelector('#itemsTable tbody');
        if (!tbody) return;

        const newRow = tbody.insertRow();
        newRow.className = 'stok-item-row';
        newRow.innerHTML = `
            <td>
                <div class="position-relative stok-produk-search-wrapper">
                    <input type="text" class="form-control stok-produk-search" placeholder="Cari nama produk..." autocomplete="off" aria-autocomplete="list" aria-controls="stokProductSearchResults${stokRowCount}" aria-expanded="false" required>
                    <input type="hidden" name="items[${stokRowCount}][produk_id]" class="stok-produk-id">
                    <div id="stokProductSearchResults${stokRowCount}" class="stok-produk-search-results list-group position-absolute top-100 start-0 w-100 d-none" role="listbox" style="z-index: 1060; max-height: 220px; overflow-y: auto;"></div>
                </div>
            </td>
            <td>
                <div class="input-group">
                    <input type="number" name="items[${stokRowCount}][qty]" class="form-control text-end stok-qty-input" required min="0.1" step="0.1" placeholder="0">
                    <span class="input-group-text stok-satuan-label">-</span>
                </div>
            </td>
            <td>
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="text" class="form-control text-end stok-harga-display" inputmode="numeric" placeholder="0" required autocomplete="off">
                    <input type="hidden" name="items[${stokRowCount}][harga_modal]" class="stok-harga-value" value="">
                </div>
            </td>
            <td class="text-end fw-bold text-primary stok-subtotal-text">Rp 0</td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-danger remove-stok-row" title="Hapus baris"><i class="bi bi-trash"></i></button>
            </td>
        `;
        addStokProductOptions(newRow);
        stokRowCount++;
    }

    document.addEventListener('input', function(e) {
        const target = e.target;
        if (!(target instanceof HTMLElement)) return;

        if (target.classList.contains('stok-produk-search')) {
            const row = target.closest('tr.stok-item-row');
            const productIdInput = row ? row.querySelector('.stok-produk-id') : null;
            const displayInput = row ? row.querySelector('.stok-harga-display') : null;
            const hiddenInput = row ? row.querySelector('.stok-harga-value') : null;

            if (productIdInput) productIdInput.value = '';
            target.setCustomValidity(target.value.trim() ? 'Pilih produk dari hasil pencarian.' : '');
            if (displayInput) displayInput.value = '';
            if (hiddenInput) hiddenInput.value = '';
            updateStokUnit(row, '');
            filterStokProducts(target);
            recalculateStokTotals();
        } else if (target.classList.contains('stok-harga-display')) {
            const row = target.closest('tr.stok-item-row');
            const rawDigits = target.value.replace(/\D/g, '');
            const hiddenInput = row ? row.querySelector('.stok-harga-value') : null;

            if (rawDigits === '') {
                target.value = '';
                if (hiddenInput) hiddenInput.value = '';
            } else {
                const numeric = parseInt(rawDigits, 10);
                target.value = formatRupiahDots(numeric);
                if (hiddenInput) hiddenInput.value = String(numeric);
            }
            recalculateStokTotals();
        } else if (target.classList.contains('stok-qty-input')) {
            recalculateStokTotals();
        }
    });

    document.addEventListener('change', function(e) {
        const target = e.target;
        if (!(target instanceof HTMLInputElement) || !target.classList.contains('stok-qty-input')) return;

        const qty = Number(target.value);
        if (target.value !== '' && Number.isFinite(qty)) {
            target.value = String(qty);
        }

        recalculateStokTotals();
    });

    document.addEventListener('click', function(e) {
        const option = e.target.closest('.stok-produk-option');
        if (option) {
            const row = option.closest('.stok-item-row');
            const searchInput = row ? row.querySelector('.stok-produk-search') : null;
            const productIdInput = row ? row.querySelector('.stok-produk-id') : null;
            const displayInput = row ? row.querySelector('.stok-harga-display') : null;
            const hiddenInput = row ? row.querySelector('.stok-harga-value') : null;
            const results = row ? row.querySelector('.stok-produk-search-results') : null;
            const hargaModal = parseInt(option.dataset.hargaModal || '0', 10) || 0;

            if (searchInput && productIdInput && displayInput && hiddenInput) {
                searchInput.value = option.dataset.produkLabel;
                searchInput.setCustomValidity('');
                searchInput.setAttribute('aria-expanded', 'false');
                productIdInput.value = option.dataset.produkId;
                hiddenInput.value = String(hargaModal);
                displayInput.value = formatRupiahDots(hargaModal);
                if (results) results.classList.add('d-none');
                updateStokUnit(row, option.dataset.satuan);
                recalculateStokTotals();
            }
            return;
        }

        const btn = e.target.closest('.remove-stok-row');
        if (btn) {
            const row = btn.closest('tr.stok-item-row');
            if (row) row.remove();
            recalculateStokTotals();
            return;
        }

        if (!e.target.closest('.stok-produk-search-wrapper')) {
            document.querySelectorAll('.stok-produk-search-results').forEach(results => {
                results.classList.add('d-none');
            });
            document.querySelectorAll('.stok-produk-search[aria-expanded="true"]').forEach(input => {
                input.setAttribute('aria-expanded', 'false');
            });
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('#itemsTable tr.stok-item-row').forEach(row => {
            addStokProductOptions(row);
            updateStokUnit(row, '');
        });
        recalculateStokTotals();
    });
</script>
@endpush
@endonce
