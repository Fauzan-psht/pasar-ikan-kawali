<div>
    <!-- Simplicity is an acquired taste. - Katharine Gerould -->
</div>
@extends('layouts.dashboard')

@section('title', 'Detail Transaksi')
@section('page_title', 'Detail Transaksi')

@section('content')
<div class="panel mb-3">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
        <div>
            <div class="text-muted small">Nomor Transaksi</div>
            <h4 class="mb-1">{{ $transaksi->nomor }}</h4>
            <div class="text-muted">{{ $transaksi->created_at->format('d M Y, H:i') }}</div>
        </div>
        <span class="badge-soft {{ $transaksi->status === 'paid' ? 'success' : ($transaksi->status === 'void' ? 'danger' : 'warning') }}">
            {{ $transaksi->status === 'paid' ? 'Sukses' : ($transaksi->status === 'void' ? 'Dibatalkan' : ucfirst($transaksi->status)) }}
        </span>
    </div>

    <div class="row g-3 mt-2">
        <div class="col-md-4">
            <div class="text-muted small">Pelanggan</div>
            <div class="fw-semibold">{{ $transaksi->pelanggan->nama ?? 'Umum' }}</div>
        </div>
        <div class="col-md-4">
            <div class="text-muted small">Metode Pembayaran</div>
            <div class="fw-semibold">{{ $transaksi->payment_method ?: '-' }}</div>
        </div>
        <div class="col-md-4">
            <div class="text-muted small">Catatan</div>
            <div class="fw-semibold">{{ $transaksi->catatan ?: '-' }}</div>
        </div>
    </div>
</div>

<div class="panel">
    <div class="panel-title"><i class="bi bi-receipt text-primary"></i> Rincian Barang</div>
    <div class="table-responsive">
        <table class="table table-custom align-middle">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Qty</th>
                    <th class="text-end">Harga Awal</th>
                    <th class="text-end">Diskon</th>
                    <th class="text-end">Harga Setelah Diskon</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksi->details as $detail)
                @php($hasDiscount = (float) $detail->harga_asli_snapshot > (float) $detail->harga_snapshot)
                <tr>
                    <td>{{ $detail->nama_snapshot }}</td>
                    <td>{{ rtrim(rtrim(number_format((float) $detail->qty, 2, '.', ''), '0'), '.') }} {{ $detail->satuan_snapshot }}</td>
                    <td class="text-end">Rp {{ number_format($detail->harga_asli_snapshot, 0, ',', '.') }}</td>
                    <td class="text-end">
                        @if($hasDiscount)
                            @if($detail->diskon_tipe_snapshot === 'nominal')
                                Rp {{ number_format($detail->diskon_nilai_snapshot, 0, ',', '.') }}
                            @else
                                {{ rtrim(rtrim(number_format($detail->diskon_nilai_snapshot, 2, ',', '.'), '0'), ',') }}%
                            @endif
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-end">Rp {{ number_format($detail->harga_snapshot, 0, ',', '.') }}</td>
                    <td class="text-end fw-semibold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="row justify-content-end">
        <div class="col-md-5 col-lg-4">
            <div class="d-flex justify-content-between mb-2">
                <span>Total Belanja</span>
                <strong>Rp {{ number_format($transaksi->total, 0, ',', '.') }}</strong>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span>Bayar</span>
                <span>Rp {{ number_format($transaksi->bayar, 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between">
                <span>Kembalian</span>
                <span>Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2 mt-4">
        <a href="{{ route('kasir.transaksi') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        <a href="{{ route('kasir.pos.struk', $transaksi->id) }}" target="_blank" class="btn btn-primary-custom">
            <i class="bi bi-printer me-1"></i> Cetak Struk
        </a>
    </div>
</div>
@endsection
