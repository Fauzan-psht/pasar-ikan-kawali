<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Preview Struk #{{ $transaksi->nomor }}</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            color: #172033;
            background: #f3f6fb;
        }

        * { box-sizing: border-box; }

        body { margin: 0; min-height: 100vh; padding: 38px 20px; }
        button, a { font: inherit; }
        .page-shell { width: min(100%, 920px); margin: 0 auto; }
        .page-heading { margin-bottom: 22px; text-align: center; }
        .eyebrow { margin: 0 0 5px; color: #58708f; font-size: 12px; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; }
        h1 { margin: 0; color: #10243f; font-size: clamp(24px, 4vw, 32px); }
        .page-subtitle { margin: 7px 0 0; color: #66758b; font-size: 14px; }
        .page-actions { display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; margin-bottom: 22px; }
        .action-button {
            display: inline-flex; min-height: 44px; align-items: center; justify-content: center; gap: 9px;
            padding: 10px 16px; border: 1px solid transparent; border-radius: 10px;
            color: #fff; cursor: pointer; font-size: 14px; font-weight: 750; text-decoration: none;
            transition: transform .15s ease, box-shadow .15s ease, background .15s ease;
        }
        .action-button:hover { transform: translateY(-1px); box-shadow: 0 8px 18px #1720331a; }
        .action-primary { background: #1769aa; }
        .action-primary:hover { background: #12598f; }
        .action-secondary { border-color: #d7dfeb; background: #fff; color: #33445d; }
        .action-danger { background: #b42332; }
        .action-danger:hover { background: #941c29; }
        .notice { margin-bottom: 18px; padding: 13px 15px; border: 1px solid; border-radius: 10px; font-size: 14px; }
        .notice-success { border-color: #a7e4c1; background: #effcf4; color: #17683b; }
        .notice-error { border-color: #f1bdc2; background: #fff3f4; color: #a11e2a; }
        .receipt-card {
            width: min(100%, 430px); margin: 0 auto; padding: 28px 30px;
            border: 1px solid #e1e7f0; border-radius: 18px; background: #fff;
            box-shadow: 0 16px 44px #1e345012;
            font-family: "Courier New", Courier, monospace; font-size: 13px; line-height: 1.5;
        }
        .receipt-header { padding-bottom: 17px; border-bottom: 1px dashed #9aa8b8; text-align: center; }
        .receipt-logo { display: block; width: auto; max-width: 88px; max-height: 54px; margin: 0 auto 10px; object-fit: contain; }
        .receipt-header h2 { margin: 0; font-size: 18px; letter-spacing: .04em; }
        .receipt-header p { margin: 4px 0 0; color: #49576b; }
        .receipt-headline { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 8px; padding: 14px 0 10px; }
        .receipt-headline strong { overflow-wrap: anywhere; }
        .status { padding: 3px 8px; border-radius: 999px; background: #eaf5ff; color: #14598a; font-family: Inter, "Segoe UI", Arial, sans-serif; font-size: 10px; font-weight: 800; letter-spacing: .05em; }
        .status-void { background: #fff0f1; color: #a11e2a; }
        .receipt-meta { padding: 10px 0; border-top: 1px dashed #c0cad6; border-bottom: 1px dashed #c0cad6; }
        .meta-row { display: grid; grid-template-columns: 78px 12px 1fr; gap: 3px; margin: 3px 0; }
        .meta-value { overflow-wrap: anywhere; }
        .customer-card { margin: 12px 0; padding: 9px 10px; border-radius: 8px; background: #f5f8fc; }
        .items { width: 100%; margin: 12px 0; border-collapse: collapse; }
        .items td { padding: 4px 0; vertical-align: top; }
        .item-name { padding-top: 8px !important; font-weight: 700; }
        .item-calculation { color: #48566b; font-size: 12px; }
        .text-end { text-align: right; white-space: nowrap; }
        .rule { margin: 11px 0; border-top: 1px dashed #9aa8b8; }
        .summary { width: 100%; border-collapse: collapse; }
        .summary td { padding: 3px 0; }
        .summary-total { font-size: 15px; font-weight: 800; }
        .void-reason { margin-top: 12px; padding: 9px 10px; border-radius: 8px; background: #fff3f4; color: #941c29; }
        .receipt-footer { padding-top: 12px; color: #455369; text-align: center; }
        .receipt-footer p { margin: 3px 0; }
        .void-dialog {
            width: min(calc(100% - 32px), 460px); padding: 0; overflow: hidden;
            border: 0; border-radius: 16px; box-shadow: 0 24px 70px #10182840;
        }
        .void-dialog::backdrop { background: #10182880; }
        .dialog-content { padding: 24px; }
        .dialog-content h2 { margin: 0; color: #172033; font-size: 20px; }
        .dialog-content p { margin: 8px 0 18px; color: #66758b; font-size: 14px; line-height: 1.5; }
        .dialog-content label { display: block; margin-bottom: 7px; color: #34445b; font-size: 13px; font-weight: 750; }
        .dialog-content textarea { width: 100%; min-height: 90px; padding: 11px 12px; border: 1px solid #cbd5e1; border-radius: 9px; font: inherit; resize: vertical; }
        .dialog-actions { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 9px; margin-top: 16px; }

        @media (max-width: 560px) {
            body { padding: 25px 14px; }
            .receipt-card { padding: 22px 18px; }
            .action-button { flex: 1 1 140px; }
        }

        @media print {
            @page { size: 80mm auto; margin: 4mm; }
            html, body { width: 100%; min-height: 0; padding: 0; background: #fff; }
            .page-shell { width: 100%; margin: 0; }
            .page-heading, .page-actions, .notice, .void-dialog { display: none !important; }
            .receipt-card { width: 100%; margin: 0; padding: 0; border: 0; border-radius: 0; box-shadow: none; font-size: 11px; }
            .receipt-header h2 { font-size: 15px; }
            .status { border: 1px solid #777; background: #fff; color: #000; }
            .status-void { border-color: #000; color: #000; }
            .customer-card { padding: 6px; background: #fff; border: 1px dashed #aaa; }
        }
    </style>
</head>
<body>
    <main class="page-shell">
        <header class="page-heading">
            <p class="eyebrow">Point of Sale</p>
            <h1>Preview Struk</h1>
            <p class="page-subtitle">Periksa transaksi sebelum mencetak atau kembali melayani pelanggan.</p>
        </header>

        @if(session('success'))
            <div class="notice notice-success" role="status">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="notice notice-error" role="alert">{{ session('error') }}</div>
        @endif

        <nav class="page-actions" aria-label="Aksi struk">
            <button type="button" class="action-button action-primary" onclick="window.print()">
                Cetak Struk
            </button>
            <a class="action-button action-secondary" href="{{ route('kasir.pos') }}">
                Kembali ke Kasir
            </a>
            @if($transaksi->kanal === 'pos' && $transaksi->status === 'paid' && $transaksi->user_id === auth()->id())
                <button type="button" class="action-button action-danger" id="openVoidDialog">
                    Void Transaksi
                </button>
            @endif
        </nav>

        <article class="receipt-card" aria-label="Struk transaksi {{ $transaksi->nomor }}">
            <header class="receipt-header">
                @if($profil->logo)
                    <img class="receipt-logo" src="{{ asset('storage/'.$profil->logo) }}" alt="Logo {{ $profil->nama }}">
                @endif
                <h2>{{ $profil->nama }}</h2>
                @if($profil->alamat)
                    <p>{{ $profil->alamat }}</p>
                @endif
                @if($profil->telepon)
                    <p>Telp: {{ $profil->telepon }}</p>
                @endif
            </header>

            <div class="receipt-headline">
                <strong>STRUK #{{ $transaksi->nomor }}</strong>
                <span class="status {{ $transaksi->status === 'void' ? 'status-void' : '' }}">{{ $transaksi->status === 'paid' ? 'LUNAS' : ($transaksi->status === 'void' ? 'DIBATALKAN' : strtoupper($transaksi->status)) }}</span>
            </div>

            <section class="receipt-meta" aria-label="Informasi transaksi">
                <div class="meta-row"><span>Tanggal</span><span>:</span><span class="meta-value">{{ $transaksi->created_at->format('d/m/Y H:i') }}</span></div>
                <div class="meta-row"><span>Kasir</span><span>:</span><span class="meta-value">{{ $transaksi->user->name ?? '-' }}</span></div>
                <div class="meta-row"><span>Pembayaran</span><span>:</span><span class="meta-value">{{ $transaksi->payment_method ?: 'Tunai' }}</span></div>
            </section>

            <div class="customer-card">
                <strong>Pelanggan</strong><br>
                {{ $transaksi->pelanggan->nama ?? 'Pelanggan Umum' }}
                @if($transaksi->pelanggan?->telepon)
                    <br>{{ $transaksi->pelanggan->telepon }}
                @endif
            </div>

            <table class="items">
                <tbody>
                    @foreach($transaksi->details as $detail)
                        <tr><td class="item-name" colspan="2">{{ $detail->nama_snapshot }}</td></tr>
                        <tr>
                            <td class="item-calculation">{{ rtrim(rtrim(number_format((float) $detail->qty, 2, ',', '.'), '0'), ',') }} {{ $detail->satuan_snapshot }} × Rp {{ number_format($detail->harga_snapshot, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @if((float) $detail->harga_asli_snapshot > (float) $detail->harga_snapshot)
                            <tr>
                                <td class="item-calculation">
                                    Diskon {{ $detail->diskon_tipe_snapshot === 'nominal' ? 'Rp '.number_format($detail->diskon_nilai_snapshot, 0, ',', '.') : rtrim(rtrim(number_format($detail->diskon_nilai_snapshot, 2, ',', '.'), '0'), ',').'%' }}
                                </td>
                                <td class="text-end item-calculation">-Rp {{ number_format(((float) $detail->harga_asli_snapshot - (float) $detail->harga_snapshot) * (float) $detail->qty, 0, ',', '.') }}</td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>

            <div class="rule"></div>
            <table class="summary">
                <tbody>
                    <tr class="summary-total"><td>TOTAL</td><td class="text-end">Rp {{ number_format($transaksi->total, 0, ',', '.') }}</td></tr>
                    <tr><td>BAYAR</td><td class="text-end">Rp {{ number_format($transaksi->bayar, 0, ',', '.') }}</td></tr>
                    <tr><td>KEMBALI</td><td class="text-end">Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</td></tr>
                </tbody>
            </table>

            @if($transaksi->status === 'void' && $transaksi->void_reason)
                <div class="void-reason"><strong>Transaksi dibatalkan</strong><br>{{ $transaksi->void_reason }}</div>
            @endif

            <footer class="receipt-footer">
                <div class="rule"></div>
                <p>Terima kasih telah berbelanja.</p>
                <p>Semoga hari Anda menyenangkan!</p>
                @if($profil->footer_struk)
                    <p>{{ $profil->footer_struk }}</p>
                @endif
            </footer>
        </article>
    </main>

    @if($transaksi->kanal === 'pos' && $transaksi->status === 'paid' && $transaksi->user_id === auth()->id())
        <dialog class="void-dialog" id="voidDialog" aria-labelledby="voidDialogTitle">
            <form class="dialog-content" method="POST" action="{{ route('kasir.pos.void', $transaksi) }}">
                @csrf
                <h2 id="voidDialogTitle">Void transaksi?</h2>
                <p>Transaksi akan ditandai batal dan stok barang akan dikembalikan. Tindakan ini tidak dapat dibatalkan.</p>
                <label for="voidReason">Alasan pembatalan</label>
                <textarea id="voidReason" name="void_reason" maxlength="255" required placeholder="Contoh: salah input jumlah"></textarea>
                <div class="dialog-actions">
                    <button type="button" class="action-button action-secondary" id="closeVoidDialog">Jangan batal</button>
                    <button type="submit" class="action-button action-danger">Ya, Void Transaksi</button>
                </div>
            </form>
        </dialog>
        <script>
            const voidDialog = document.getElementById('voidDialog');
            document.getElementById('openVoidDialog').addEventListener('click', () => voidDialog.showModal());
            document.getElementById('closeVoidDialog').addEventListener('click', () => voidDialog.close());
        </script>
    @endif
</body>
</html>
