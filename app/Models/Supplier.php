<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'telepon', 'alamat', 'status'];

    protected $casts = ['status' => 'boolean'];

    public function stokMasuks()
    {
        return $this->hasMany(StokMasuk::class);
    }

    public function stokMasukDetails()
    {
        return $this->hasManyThrough(DetailStokMasuk::class, StokMasuk::class);
    }
}
