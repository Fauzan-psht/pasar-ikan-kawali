<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    use HasFactory;

    protected $fillable = ['judul', 'deskripsi', 'gambar', 'urutan', 'status'];

    protected function casts(): array
    {
        return ['status' => 'boolean'];
    }

    public function scopeAktif($query)
    {
        return $query->where('status', true);
    }
}
