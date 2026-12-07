@php
    $formType = $formType ?? null;
    $useOld = $formType === null || old('_form_type') === $formType;
    $val = fn (string $field, $default = '') => $useOld ? old($field, $default) : $default;
    $switchId = 'statusSwitch' . ($produk->id ?? 'Create');
@endphp

<div class="row g-3">
    <div class="col-lg-8">
        <div class="panel mb-3">
            <div class="panel-title"><i class="bi bi-box-seam text-primary"></i> Informasi Produk</div>
            
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
                <input type="text" name="nama" class="form-control @if($useOld) @error('nama') is-invalid @enderror @endif" value="{{ $val('nama', $produk->nama ?? '') }}" required placeholder="Contoh: Lele Segar / Benih Nila 5-7cm">
                @if($useOld) @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror @endif
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                    @php($selectedKategoriId = $val('kategori_id', $produk->kategori_id ?? ''))
                    @php($selectedKategori = $kategoris->firstWhere('id', (int) $selectedKategoriId))
                    <div class="category-search-field js-category-search-wrapper">
                        <input type="text" class="form-control js-category-search-input @if($useOld) @error('kategori_id') is-invalid @enderror @endif" value="{{ $selectedKategori ? '[' . ucfirst($selectedKategori->tipe) . '] ' . $selectedKategori->nama : '' }}" placeholder="Ketik nama kategori untuk mencari..." autocomplete="off" aria-label="Cari kategori">
                        <input type="hidden" name="kategori_id" class="js-category-search-value" value="{{ $selectedKategoriId }}" required>
                        <div class="category-search-results js-category-search-results" role="listbox"></div>
                    </div>
                    <div class="invalid-feedback">Kategori wajib dipilih.</div>
                    @if($useOld) @error('kategori_id') <div class="invalid-feedback">{{ $message }}</div> @enderror @endif
                    <div class="js-category-search-options d-none">
                        @foreach($kategoris as $k)
                            <button type="button" class="category-search-option" data-category-id="{{ $k->id }}" data-category-label="[{{ ucfirst($k->tipe) }}] {{ $k->nama }}">[{{ ucfirst($k->tipe) }}] {{ $k->nama }}</button>
                        @endforeach
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3" placeholder="Jelaskan keunggulan produk...">{{ $val('deskripsi', $produk->deskripsi ?? '') }}</textarea>
                </div>
            </div>

        </div>

        <div class="panel">
            <div class="panel-title"><i class="bi bi-tags text-primary"></i> Harga & Stok</div>
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">Tipe Produk <span class="text-danger">*</span></label>
                    <select name="tipe_produk" class="form-select js-select2" required>
                        <option value="konsumsi" {{ ($val('tipe_produk', $produk->tipe_produk ?? '') == 'konsumsi') ? 'selected' : '' }}>Ikan Konsumsi</option>
                        <option value="benih" {{ ($val('tipe_produk', $produk->tipe_produk ?? '') == 'benih') ? 'selected' : '' }}>Benih Ikan</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">Satuan Utama <span class="text-danger">*</span></label>
                    <select name="satuan" class="form-select js-select2" required>
                        <option value="kg" {{ ($val('satuan', $produk->satuan ?? '') == 'kg') ? 'selected' : '' }}>Kilogram (kg)</option>
                        <option value="ekor" {{ ($val('satuan', $produk->satuan ?? '') == 'ekor') ? 'selected' : '' }}>Ekor</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">Harga Jual Utama (Rp) <span class="text-danger">*</span></label>
                    <input type="text" name="harga_jual" class="form-control @if($useOld) @error('harga_jual') is-invalid @enderror @endif" value="{{ $val('harga_jual', $produk->harga_jual ?? '') }}" required inputmode="numeric" data-currency-input data-price-role="jual" autocomplete="off">
                    @if($useOld) @error('harga_jual') <div class="invalid-feedback">{{ $message }}</div> @enderror @endif
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold text-primary">Harga Jual per Kg (Opsional)</label>
                    <input type="text" name="harga_jual_kg" class="form-control border-primary" value="{{ $val('harga_jual_kg', $produk->harga_jual_kg ?? '') }}" inputmode="numeric" data-currency-input autocomplete="off" placeholder="Khusus Benih">
                    <small class="text-muted" style="font-size: 0.75rem;">Isi jika benih juga dijual per kg.</small>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Harga Modal (Rp)</label>
                    <input type="text" name="harga_modal" class="form-control @if($useOld) @error('harga_modal') is-invalid @enderror @endif" value="{{ $val('harga_modal', $produk->harga_modal ?? 0) }}" inputmode="numeric" data-currency-input data-price-role="modal" autocomplete="off">
                    @if($useOld) @error('harga_modal') <div class="invalid-feedback">{{ $message }}</div> @enderror @endif
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Stok Saat Ini <span class="text-danger">*</span></label>
                    <input type="number" step="0.1" name="stok" class="form-control" value="{{ $val('stok', $produk->stok ?? 0) }}" data-quantity-input required min="0">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Batas Stok Minimum <span class="text-danger">*</span></label>
                    <input type="number" step="0.1" name="stok_minimum" class="form-control" value="{{ $val('stok_minimum', $produk->stok_minimum ?? 0) }}" data-quantity-input required min="0">
                </div>
            </div>
        </div>

    </div>

    <div class="col-lg-4">
        <div class="panel mb-3">
            <div class="panel-title"><i class="bi bi-image text-primary"></i> Foto Produk</div>
            <img @if(isset($produk) && $produk->foto) src="{{ asset('storage/'.$produk->foto) }}" @endif data-photo-preview class="img-thumbnail mb-2 w-100 {{ isset($produk) && $produk->foto ? '' : 'd-none' }}" style="object-fit:cover; max-height:200px;" alt="Pratinjau foto produk">
            <input type="file" name="foto" class="form-control photo-input @if($useOld) @error('foto') is-invalid @enderror @endif" accept="image/*" data-preview-target="[data-photo-preview]">
            <small class="text-muted d-block mt-2">Format: JPG, PNG, WEBP. Maks: 2MB.</small>
            @if($useOld) @error('foto') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror @endif
        </div>

        <div class="panel mb-3">
            <div class="panel-title"><i class="bi bi-gear text-primary"></i> Pengaturan</div>
            <div class="form-check form-switch mt-2">
                <input class="form-check-input" type="checkbox" name="status" value="1" id="{{ $switchId }}" {{ ($val('status', $produk->status ?? 1) == 1) ? 'checked' : '' }}>
                <label class="form-check-label fw-semibold" for="{{ $switchId }}">Tampilkan di Katalog (Aktif)</label>
            </div>
        </div>
    </div>
</div>
