<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'aksi', 'model', 'model_id', 'before', 'after', 'ip',
    ];

    protected $casts = [
        'before' => 'array',
        'after' => 'array',
    ];

    public function getBeforeAttribute($value)
    {
        return $this->decodeLegacyJson($value);
    }

    public function getAfterAttribute($value)
    {
        return $this->decodeLegacyJson($value);
    }

    private function decodeLegacyJson($value)
    {
        if (! is_string($value)) {
            return $value;
        }

        $trimmed = trim($value);
        if ($trimmed === '' || strtolower($trimmed) === 'null') {
            return null;
        }

        $decoded = json_decode($trimmed, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return $value;
        }

        if (is_string($decoded)) {
            $decodedAgain = json_decode($decoded, true);

            return json_last_error() === JSON_ERROR_NONE ? $decodedAgain : $decoded;
        }

        return $decoded;
    }

    /**
     * Format array data log menjadi daftar label-nilai yang mudah dibaca manusia.
     *
     * @return array<int, array{key: string, label: string, value: string, image_url: ?string, image_missing: bool}>
     */
    public function formatDetailEntries($data): array
    {
        if (! is_array($data) || empty($data)) {
            return [];
        }

        $labels = [
            'id' => 'ID',
            'kategori_id' => 'Kategori ID',
            'user_id' => 'User ID',
            'pelanggan_id' => 'Pelanggan ID',
            'supplier_id' => 'Supplier ID',
            'nama' => 'Nama',
            'judul' => 'Judul',
            'slug' => 'Slug',
            'deskripsi' => 'Deskripsi',
            'foto' => 'Foto',
            'gambar' => 'Gambar',
            'logo' => 'Logo',
            'banner' => 'Banner',
            'profile_photo_path' => 'Foto Profil',
            'tipe_produk' => 'Tipe Produk',
            'satuan' => 'Satuan',
            'harga_jual' => 'Harga Jual',
            'harga_jual_kg' => 'Harga Jual / Kg',
            'harga_modal' => 'Harga Modal',
            'diskon_tipe' => 'Tipe Diskon',
            'diskon_nilai' => 'Nilai Diskon',
            'catatan' => 'Catatan',
            'stok' => 'Stok',
            'stok_minimum' => 'Stok Minimum',
            'status' => 'Status',
            'urutan' => 'Urutan',
            'created_at' => 'Dibuat Pada',
            'updated_at' => 'Diperbarui Pada',
        ];

        $currencyKeys = [
            'harga_jual', 'harga_jual_kg', 'harga_modal', 'harga', 'total',
            'bayar', 'kembalian', 'subtotal', 'nominal',
        ];
        $quantityKeys = ['stok', 'stok_minimum', 'qty'];
        $timestampKeys = ['created_at', 'updated_at', 'deleted_at', 'void_at'];
        $imageKeys = ['foto', 'gambar', 'logo', 'banner', 'profile_photo_path'];

        $entries = [];
        foreach ($data as $key => $value) {
            $keyStr = (string) $key;
            $label = $labels[$keyStr] ?? Str::headline($keyStr);
            $formatted = $this->formatDetailValue($keyStr, $value, $data, $currencyKeys, $quantityKeys, $timestampKeys);
            $imageInfo = $this->resolveImagePreview($keyStr, $value, $imageKeys);

            $entries[] = [
                'key' => $keyStr,
                'label' => $label,
                'value' => $formatted,
                'image_url' => $imageInfo['url'],
                'image_missing' => $imageInfo['missing'],
            ];
        }

        return $entries;
    }

    /**
     * @return array{url: ?string, missing: bool}
     */
    private function resolveImagePreview(string $key, $value, array $imageKeys): array
    {
        if (! is_string($value)) {
            return ['url' => null, 'missing' => false];
        }

        $trimmed = trim($value);
        if ($trimmed === '') {
            return ['url' => null, 'missing' => false];
        }

        $isImagePath = in_array($key, $imageKeys, true)
            || preg_match('/\.(jpe?g|png|webp|gif|svg)$/i', $trimmed) === 1;

        if (! $isImagePath) {
            return ['url' => null, 'missing' => false];
        }

        if (Str::startsWith($trimmed, ['http://', 'https://'])) {
            return ['url' => $trimmed, 'missing' => false];
        }

        $relativePath = ltrim(preg_replace('#^storage/#', '', $trimmed), '/');
        if (Storage::disk('public')->exists($relativePath)) {
            return ['url' => asset('storage/'.$relativePath), 'missing' => false];
        }

        if (file_exists(public_path($trimmed))) {
            return ['url' => asset($trimmed), 'missing' => false];
        }

        return ['url' => null, 'missing' => true];
    }

    private function formatDetailValue(
        string $key,
        $value,
        array $context,
        array $currencyKeys,
        array $quantityKeys,
        array $timestampKeys
    ): string {
        if ($value === null || $value === '') {
            return '-';
        }

        if ($key === 'status') {
            if (is_bool($value) || $value === 0 || $value === 1 || $value === '0' || $value === '1') {
                return (bool) $value ? 'Aktif' : 'Nonaktif';
            }
        }

        if (is_bool($value)) {
            return $value ? 'Ya' : 'Tidak';
        }

        if (is_array($value)) {
            return json_encode($value, JSON_UNESCAPED_UNICODE) ?: '-';
        }

        if ($key === 'diskon_nilai' && is_numeric($value)) {
            if (($context['diskon_tipe'] ?? null) === 'nominal') {
                return 'Rp '.number_format((float) $value, 0, ',', '.');
            }
            if (($context['diskon_tipe'] ?? null) === 'persen') {
                return rtrim(rtrim(number_format((float) $value, 2, ',', '.'), '0'), ',').'%';
            }
        }

        if (in_array($key, $currencyKeys, true) && is_numeric($value)) {
            return 'Rp '.number_format((float) $value, 0, ',', '.');
        }

        if (in_array($key, $quantityKeys, true) && is_numeric($value)) {
            $formattedQty = rtrim(rtrim(number_format((float) $value, 2, ',', '.'), '0'), ',');

            return $formattedQty !== '' ? $formattedQty : '0';
        }

        if (in_array($key, $timestampKeys, true) && is_string($value)) {
            try {
                return Carbon::parse($value)->timezone(config('app.timezone'))->format('d/m/Y H:i:s');
            } catch (\Throwable) {
                return $value;
            }
        }

        return (string) $value;
    }

    public function aksiBadgeClass(): string
    {
        $aksi = Str::lower((string) $this->aksi);

        if (str_contains($aksi, 'hapus') || str_contains($aksi, 'nonaktif')) {
            return 'danger';
        }

        if (str_contains($aksi, 'update') || str_contains($aksi, 'ubah') || str_contains($aksi, 'edit')) {
            return 'warning';
        }

        if (str_contains($aksi, 'tambah') || str_contains($aksi, 'buat')) {
            return 'success';
        }

        return 'info';
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
