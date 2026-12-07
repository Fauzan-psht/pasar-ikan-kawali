<?php

namespace App\Services;

use App\Models\Produk;
use App\Models\StokMovement;
use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;

class TransactionVoidService
{
    public function handle(Transaksi $transaksi, string $reason, int $userId): bool
    {
        return DB::transaction(function () use ($transaksi, $reason, $userId): bool {
            $lockedTransaction = Transaksi::query()
                ->lockForUpdate()
                ->findOrFail($transaksi->id);

            if ($lockedTransaction->status === 'void') {
                return false;
            }

            $lockedTransaction->update([
                'status' => 'void',
                'void_reason' => $reason,
                'void_at' => now(),
                'void_by' => $userId,
            ]);

            $details = $lockedTransaction->details()
                ->orderBy('produk_id')
                ->get();

            foreach ($details as $detail) {
                if (! $detail->produk_id) {
                    continue;
                }

                $product = Produk::query()
                    ->lockForUpdate()
                    ->find($detail->produk_id);

                if (! $product) {
                    continue;
                }

                $product->increment('stok', $detail->qty);

                StokMovement::create([
                    'produk_id' => $product->id,
                    'tipe' => 'void',
                    'qty' => $detail->qty,
                    'source_type' => Transaksi::class,
                    'source_id' => $lockedTransaction->id,
                    'user_id' => $userId,
                    'alasan' => 'Void Transaksi: '.$reason,
                ]);
            }

            return true;
        }, attempts: 3);
    }
}
