<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicProductDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_stock_displays_without_trailing_zero_decimals_on_public_pages(): void
    {
        $kategori = Kategori::create([
            'nama' => 'Ikan Air Tawar',
            'tipe' => 'konsumsi',
        ]);
        $produkUtuh = $this->createProduct('Gurame Segar', $kategori, 100);
        $produkDesimal = $this->createProduct('Nila Segar', $kategori, 1.5);

        $this->get(route('public.produk.detail', $produkUtuh->slug))
            ->assertOk()
            ->assertSee('100 kg')
            ->assertDontSee('100,00 kg');

        $this->get(route('public.katalog'))
            ->assertOk()
            ->assertSee('Stok: 100 kg')
            ->assertSee('Stok: 1,5 kg');
    }

    private function createProduct(string $nama, Kategori $kategori, float $stok): Produk
    {
        return Produk::create([
            'kategori_id' => $kategori->id,
            'nama' => $nama,
            'slug' => str()->slug($nama),
            'tipe_produk' => 'konsumsi',
            'satuan' => 'kg',
            'harga_jual' => 25000,
            'stok' => $stok,
            'stok_minimum' => 2,
            'status' => true,
        ]);
    }
}
