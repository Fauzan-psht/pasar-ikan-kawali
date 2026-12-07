<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Produk extends Model
{
    use HasFactory;

    protected $fillable = [
        'kategori_id', 'nama', 'slug', 'deskripsi', 'foto',
        'tipe_produk', 'satuan', 'harga_jual', 'harga_jual_kg', 'harga_modal',
        'catatan',
        'stok', 'stok_minimum', 'status',
    ];

    protected $casts = [
        'harga_jual' => 'decimal:2',
        'harga_jual_kg' => 'decimal:2',
        'harga_modal' => 'decimal:2',
        'stok' => 'decimal:2',
        'stok_minimum' => 'decimal:2',
        'status' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function ($produk) {
            if (empty($produk->slug)) {
                $produk->slug = Str::slug($produk->nama).'-'.Str::random(4);
            }
        });
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function detailTransaksis(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class);
    }

    public function detailPesanans(): HasMany
    {
        return $this->hasMany(DetailPesanan::class);
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function minimumOrderQuantity(): float
    {
        return $this->satuan === 'kg' ? 0.5 : 1.0;
    }

    public function acceptsOrderQuantity($quantity): bool
    {
        $qty = (float) $quantity;
        if ($qty < $this->minimumOrderQuantity()) {
            return false;
        }
        if ($this->satuan === 'ekor' && floor($qty) !== $qty) {
            return false;
        }

        return true;
    }

    public function scopeAktif($query)
    {
        return $query->where('status', true);
    }

    public function scopeKonsumsi($query)
    {
        return $query->where('tipe_produk', 'konsumsi');
    }

    public function scopeBenih($query)
    {
        return $query->where('tipe_produk', 'benih');
    }

    public function getHargaFormatAttribute(): string
    {
        return 'Rp '.number_format((float) $this->harga_jual, 0, ',', '.');
    }

    public function getStokFormatAttribute(): string
    {
        return rtrim(rtrim(number_format((float) $this->stok, 2, ',', '.'), '0'), ',');
    }

    /**
     * Harga per kg untuk produk benih (harga sekunder).
     */
    public function hargaPerKg(): float
    {
        return (float) ($this->harga_jual_kg ?? 0) > 0 ? (float) $this->harga_jual_kg : (float) $this->harga_jual;
    }

    public function hargaUntukSatuan(?string $satuan = null): float
    {
        $satuan = $satuan ?: $this->satuan;

        return $satuan === 'kg' && $this->satuan !== 'kg'
            ? $this->hargaPerKg()
            : (float) $this->harga_jual;
    }
}
