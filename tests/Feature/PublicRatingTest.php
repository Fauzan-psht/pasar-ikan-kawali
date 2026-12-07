<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Rating;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicRatingTest extends TestCase
{
    use RefreshDatabase;

    public function test_review_form_lists_active_catalog_products(): void
    {
        $kategori = $this->createCategory();
        $produkAktif = $this->createProduct('Gurame Segar', $kategori);
        $produkNonaktif = $this->createProduct('Ikan Tidak Aktif', $kategori, false);

        $this->get(route('public.ulasan'))
            ->assertOk()
            ->assertSee('id="reviewProductSearch"', false)
            ->assertSee('value="Gurame Segar" data-product-id="'.$produkAktif->id.'"', false)
            ->assertDontSee('value="Ikan Tidak Aktif" data-product-id="'.$produkNonaktif->id.'"', false);
    }

    public function test_approved_review_is_shown_only_on_its_selected_product_page(): void
    {
        $kategori = $this->createCategory();
        $produkDinilai = $this->createProduct('Gurame Segar', $kategori);
        $produkLain = $this->createProduct('Ikan Nila', $kategori);
        Rating::create([
            'produk_id' => $produkDinilai->id,
            'nama' => 'Pembeli',
            'rating' => 5,
            'komentar' => 'Gurame segar.',
            'status' => 'approved',
        ]);

        $this->get(route('public.produk.detail', $produkDinilai->slug))
            ->assertOk()
            ->assertSee('Gurame segar.');

        $this->get(route('public.produk.detail', $produkLain->slug))
            ->assertOk()
            ->assertDontSee('Gurame segar.');
    }

    public function test_review_submission_is_saved_for_the_selected_product(): void
    {
        $produk = $this->createProduct('Gurame Segar', $this->createCategory());

        $this->from(route('public.ulasan'))
            ->post(route('public.rating.store'), $this->reviewPayload($produk->id))
            ->assertRedirect(route('public.ulasan'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('ratings', [
            'produk_id' => $produk->id,
            'nama' => 'Pembeli',
            'rating' => 5,
            'status' => 'pending',
        ]);
    }

    public function test_review_submission_requires_a_catalog_product(): void
    {
        $this->from(route('public.ulasan'))
            ->post(route('public.rating.store'), $this->reviewPayload())
            ->assertRedirect(route('public.ulasan'))
            ->assertSessionHasErrors([
                'produk_id' => 'Pilih ikan dari katalog yang ingin Anda ulas.',
            ]);

        $this->assertDatabaseCount('ratings', 0);
    }

    public function test_review_submission_rejects_inactive_catalog_products(): void
    {
        $produkNonaktif = $this->createProduct('Ikan Tidak Aktif', $this->createCategory(), false);

        $this->from(route('public.ulasan'))
            ->post(route('public.rating.store'), $this->reviewPayload($produkNonaktif->id))
            ->assertRedirect(route('public.ulasan'))
            ->assertSessionHasErrors([
                'produk_id' => 'Ikan yang dipilih tidak tersedia di katalog.',
            ]);

        $this->assertDatabaseCount('ratings', 0);
    }

    private function createCategory(): Kategori
    {
        return Kategori::create([
            'nama' => 'Ikan Air Tawar',
            'tipe' => 'konsumsi',
        ]);
    }

    private function createProduct(string $nama, Kategori $kategori, bool $aktif = true): Produk
    {
        return Produk::create([
            'kategori_id' => $kategori->id,
            'nama' => $nama,
            'slug' => str()->slug($nama),
            'tipe_produk' => 'konsumsi',
            'satuan' => 'kg',
            'harga_jual' => 25000,
            'stok' => 5,
            'status' => $aktif,
        ]);
    }

    /**
     * @return array<string, int|string>
     */
    private function reviewPayload(?int $produkId = null): array
    {
        $payload = [
            'nama' => 'Pembeli',
            'rating' => 5,
            'komentar' => 'Ikannya segar.',
        ];

        if ($produkId !== null) {
            $payload['produk_id'] = $produkId;
        }

        return $payload;
    }
}
