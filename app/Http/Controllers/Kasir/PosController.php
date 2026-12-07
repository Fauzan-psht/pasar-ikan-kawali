<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\DetailTransaksi;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\ProfilPasar;
use App\Models\StokMovement;
use App\Models\Transaksi;
use App\Services\TransactionVoidService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function index()
    {
        // Ambil semua produk yang aktif dan stoknya > 0
        $produks = Produk::aktif()->where('stok', '>', 0)->with('kategori')->orderBy('nama')->get();
        $pelanggans = Pelanggan::orderBy('nama')->get(); // Tambahan Pelanggan

        return view('kasir.pos.index', compact('produks', 'pelanggans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:produks,id',
            'items.*.qty' => 'required|numeric|min:0.1',
            'items.*.satuan' => 'nullable|in:kg,ekor',
            'items.*.diskon_tipe' => 'nullable|in:persen,nominal',
            'items.*.diskon_nilai' => 'nullable|numeric|min:0',
            'payment_method' => 'nullable|in:tunai,qris',
            'bayar' => 'required_if:payment_method,tunai|required_without:payment_method|numeric|min:0',
            'pelanggan_id' => 'nullable|exists:pelanggans,id', // Validasi Pelanggan
            'catatan' => 'nullable|string|max:2000',
        ]);

        try {
            DB::beginTransaction();

            $total = 0;
            $itemsToInsert = [];
            $paymentMethod = $request->input('payment_method') ?: 'tunai';

            // 1. Validasi stok & hitung diskon per item kasir.
            foreach ($request->items as $item) {
                $produk = Produk::lockForUpdate()->find($item['id']);

                if ($produk->stok < $item['qty']) {
                    throw new \Exception("Stok {$produk->nama} tidak mencukupi. Sisa: {$produk->stok}");
                }

                $satuan = in_array($item['satuan'] ?? null, ['kg', 'ekor'], true) ? $item['satuan'] : $produk->satuan;
                $hargaAsli = ($satuan === 'kg' && $produk->satuan !== 'kg')
                    ? $produk->hargaPerKg()
                    : (float) $produk->harga_jual;

                $diskonTipe = in_array($item['diskon_tipe'] ?? null, ['persen', 'nominal'], true)
                    ? $item['diskon_tipe']
                    : 'persen';
                $diskonNilai = max(0, (float) ($item['diskon_nilai'] ?? 0));
                $potongan = $diskonTipe === 'nominal'
                    ? min($diskonNilai, $hargaAsli)
                    : $hargaAsli * min(100, $diskonNilai) / 100;
                $harga = max(0, $hargaAsli - $potongan);

                $harga = round($harga, 2);
                $subtotal = $harga * $item['qty'];
                $total += $subtotal;

                $itemsToInsert[] = [
                    'produk_id' => $produk->id,
                    'nama_snapshot' => $produk->nama,
                    'qty' => $item['qty'],
                    'satuan_snapshot' => $satuan,
                    'harga_snapshot' => $harga,
                    'harga_asli_snapshot' => $hargaAsli,
                    'diskon_nilai_snapshot' => $diskonNilai,
                    'diskon_tipe_snapshot' => $diskonTipe,
                    'harga_modal_snapshot' => $produk->harga_modal ?? 0,
                    'subtotal' => $subtotal,
                ];

                // Kurangi stok
                $produk->decrement('stok', $item['qty']);
            }

            $bayar = $paymentMethod === 'qris' ? $total : (float) $request->bayar;

            if ($paymentMethod === 'tunai' && $bayar < $total) {
                throw new \Exception('Uang bayar kurang dari total tagihan.');
            }

            // 2. Buat Header Transaksi
            $transaksi = Transaksi::create([
                'nomor' => Transaksi::generateNomor(),
                'user_id' => auth()->id(),
                'pelanggan_id' => $request->pelanggan_id, // Simpan pelanggan
                'kanal' => 'pos',
                'total' => $total,
                'bayar' => $bayar,
                'kembalian' => max(0, $bayar - $total),
                'catatan' => $request->catatan,
                'status' => 'paid',
                'payment_method' => $paymentMethod === 'qris' ? 'QRIS' : 'Tunai',
                'payment_status' => 'paid',
            ]);

            // 3. Simpan Detail Transaksi & Stok Movement
            foreach ($itemsToInsert as $item) {
                $item['transaksi_id'] = $transaksi->id;
                DetailTransaksi::create($item);

                StokMovement::create([
                    'produk_id' => $item['produk_id'],
                    'tipe' => 'keluar',
                    'qty' => $item['qty'],
                    'source_type' => Transaksi::class,
                    'source_id' => $transaksi->id,
                    'user_id' => auth()->id(),
                    'alasan' => 'Penjualan POS',
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil!',
                'redirect' => route('kasir.pos.struk', $transaksi->id),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function struk(Transaksi $transaksi)
    {
        if ($transaksi->user_id !== auth()->id() && ! auth()->user()->isAdmin()) {
            abort(404);
        }

        $transaksi->load('details', 'user', 'pelanggan');
        $profil = ProfilPasar::current();

        return view('kasir.pos.struk', compact('transaksi', 'profil'));
    }

    public function void(Request $request, Transaksi $transaksi, TransactionVoidService $voidTransaction): RedirectResponse
    {
        abort_unless(
            $transaksi->user_id === auth()->id()
                && $transaksi->kanal === 'pos',
            404
        );

        if ($transaksi->status !== 'paid') {
            return redirect()->route('kasir.pos.struk', $transaksi)
                ->with('error', 'Hanya transaksi POS yang lunas yang dapat dibatalkan.');
        }

        $validated = $request->validate([
            'void_reason' => ['required', 'string', 'max:255'],
        ]);

        if (! $voidTransaction->handle($transaksi, $validated['void_reason'], (int) auth()->id())) {
            return redirect()->route('kasir.pos.struk', $transaksi)
                ->with('error', 'Transaksi ini sudah dibatalkan sebelumnya.');
        }

        return redirect()->route('kasir.pos.struk', $transaksi)
            ->with('success', 'Transaksi berhasil dibatalkan dan stok telah dikembalikan.');
    }
}
