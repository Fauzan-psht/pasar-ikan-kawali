<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bukti Stok Masuk {{ $stok->nomor }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 24px; color: #172033; font-family: Arial, sans-serif; font-size: 13px; }
        .sheet { max-width: 820px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #0d3b66; padding-bottom: 14px; margin-bottom: 18px; }
        h1 { margin: 0 0 5px; color: #0d3b66; font-size: 22px; }
        h2 { margin: 0 0 4px; color: #0d3b66; font-size: 18px; }
        p { margin: 3px 0; }
        .meta { display: grid; grid-template-columns: 1fr 1fr; gap: 8px 24px; margin-bottom: 18px; }
        .meta-item { border-bottom: 1px solid #d8dee8; padding: 7px 0; }
        .label { display: block; color: #64748b; font-size: 11px; margin-bottom: 3px; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #aeb8c6; padding: 9px 10px; text-align: left; }
        th { background: #eaf1f8; color: #0d3b66; font-size: 11px; text-transform: uppercase; }
        .number, .qty, .money { text-align: right; }
        tfoot th { background: #f5f7fa; font-size: 13px; }
        .note { margin-top: 20px; padding: 10px 12px; border: 1px solid #d8dee8; border-radius: 4px; }
        .actions { margin: 22px auto 0; max-width: 820px; display: flex; gap: 8px; }
        button { border: 0; border-radius: 4px; background: #1e6bb8; color: #fff; cursor: pointer; padding: 9px 14px; }
        a { color: #0d3b66; padding: 9px 14px; }
        @media print {
            body { padding: 0; }
            .actions { display: none; }
        }
    </style>
</head>
<body>
    @php($total = $stok->details->sum('subtotal'))
    <main class="sheet">
        <header class="header">
            <div>
                <h1>Bukti Penerimaan Stok</h1>
                <p>Pasar Ikan Kawali</p>
            </div>
            <div style="text-align:right;"><strong>{{ $stok->nomor }}</strong><br>{{ $stok->tanggal->format('d/m/Y') }}</div>
        </header>

        <section class="meta">
            <div class="meta-item"><span class="label">Supplier</span><strong>{{ $stok->supplier->nama ?? '-' }}</strong></div>
            <div class="meta-item"><span class="label">Dicatat oleh</span><strong>{{ $stok->user->name ?? '-' }}</strong></div>
            <div class="meta-item"><span class="label">Telepon Supplier</span><strong>{{ $stok->supplier->telepon ?? '-' }}</strong></div>
            <div class="meta-item"><span class="label">Status</span><strong>{{ strtoupper($stok->status) }}</strong></div>
        </section>

        <table>
            <thead><tr><th style="width:45px;">No</th><th>Produk</th><th class="qty">Qty</th><th class="money">Harga Modal</th><th class="money">Subtotal</th></tr></thead>
            <tbody>
                @foreach($stok->details as $i => $detail)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $detail->produk->nama ?? 'Produk Dihapus' }}</td>
                    <td class="qty">{{ rtrim(rtrim(number_format($detail->qty, 2, '.', ''), '0'), '.') }} {{ $detail->produk->satuan ?? '' }}</td>
                    <td class="money">Rp {{ number_format($detail->harga_modal, 0, ',', '.') }}</td>
                    <td class="money">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot><tr><th colspan="4" class="money">TOTAL PENERIMAAN</th><th class="money">Rp {{ number_format($total, 0, ',', '.') }}</th></tr></tfoot>
        </table>

        <div class="note"><span class="label">Catatan</span>{{ $stok->catatan ?: '-' }}</div>
    </main>
    <div class="actions"><button type="button" onclick="window.print()">Cetak / Simpan PDF</button><a href="javascript:window.close()">Tutup</a></div>
</body>
</html>
