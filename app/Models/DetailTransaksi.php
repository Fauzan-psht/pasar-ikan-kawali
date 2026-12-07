<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaksi_id', 'produk_id', 'nama_snapshot', 'qty',
        'satuan_snapshot', 'harga_snapshot', 'subtotal',
        'harga_asli_snapshot', 'diskon_nilai_snapshot', 'diskon_tipe_snapshot', 'harga_modal_snapshot',
    ];

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class);
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}
