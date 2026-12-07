<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\ProfilPasar;
use App\Models\Rating;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicVisitorThemeTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_navigation_hides_login_button_and_shows_theme_toggle(): void
    {
        $response = $this->get(route('public.home'));

        $response->assertOk()
            ->assertSee('id="publicThemeToggle"', false)
            ->assertSee('visitor-theme', false)
            ->assertDontSee('href="'.route('login').'"', false);
    }

    public function test_home_layanan_section_uses_underwater_navy_design_without_altering_content(): void
    {
        $response = $this->get(route('public.home'));

        $response->assertOk()
            ->assertSee('class="underwater-section layanan-underwater py-5"', false)
            ->assertSee('class="underwater-section underwater-surface py-5"', false)
            ->assertSee('underwater-section__rays', false)
            ->assertSee('underwater-section__texture', false)
            ->assertSee('underwater-section__waves', false)
            ->assertDontSee('layanan-underwater__fauna', false)
            ->assertSee('Kenapa Belanja di Pasar Ikan Kawali?')
            ->assertSee('Selalu Segar')
            ->assertSee('Harga Bersaing')
            ->assertSee('Ambil atau Kirim');
    }

    public function test_public_pages_use_soft_underwater_surface_background(): void
    {
        foreach (['public.katalog', 'public.profil', 'public.galeri', 'public.ulasan', 'public.kontak'] as $routeName) {
            $this->get(route($routeName))
                ->assertOk()
                ->assertSee('class="underwater-section underwater-surface py-5"', false)
                ->assertSee('underwater-section__texture', false)
                ->assertSee('underwater-section__waves', false);
        }
    }

    public function test_public_footer_displays_market_short_description(): void
    {
        $profil = ProfilPasar::current();
        $profil->update([
            'deskripsi' => 'Pasar ikan air tawar terpercaya di Kawali untuk keluarga dan budidaya.',
        ]);

        $response = $this->get(route('public.katalog'));

        $response->assertOk()
            ->assertSee('<footer class="footer">', false)
            ->assertSee('Pasar ikan air tawar terpercaya di Kawali untuk keluarga dan budidaya.');
    }

    public function test_catalog_uses_species_specific_fish_photos_without_overriding_admin_photos(): void
    {
        $kategori = Kategori::create([
            'nama' => 'Ikan Air Tawar',
            'tipe' => 'konsumsi',
        ]);
        $commonAttributes = [
            'kategori_id' => $kategori->id,
            'tipe_produk' => 'konsumsi',
            'satuan' => 'kg',
            'harga_jual' => 25000,
            'stok' => 5,
            'status' => true,
        ];
        Produk::create($commonAttributes + [
            'nama' => 'Gurame Segar',
            'slug' => 'gurame-segar',
        ]);
        Produk::create($commonAttributes + [
            'nama' => 'Mujair Segar',
            'slug' => 'mujair-segar',
        ]);
        Produk::create($commonAttributes + [
            'nama' => 'Ikan Dengan Foto',
            'slug' => 'ikan-dengan-foto',
            'foto' => 'produk/ikan-asli.jpg',
        ]);

        $this->get(route('public.katalog'))
            ->assertOk()
            ->assertSee('src="'.asset('images/fish-fallback/gurame.jpg').'"', false)
            ->assertSee('src="'.asset('images/fish-fallback/mujair.jpg').'"', false)
            ->assertSee('src="'.asset('storage/produk/ikan-asli.jpg').'"', false)
            ->assertSee('Foto sementara: George Chernilevsky / Wikimedia Commons (Public domain)')
            ->assertDontSee('ikan-placeholder.svg');
    }

    public function test_home_featured_products_use_species_specific_fallback_photos(): void
    {
        $kategori = Kategori::create([
            'nama' => 'Ikan Air Tawar',
            'tipe' => 'konsumsi',
        ]);
        $commonAttributes = [
            'kategori_id' => $kategori->id,
            'tipe_produk' => 'konsumsi',
            'satuan' => 'kg',
            'harga_jual' => 25000,
            'stok' => 5,
            'status' => true,
        ];
        Produk::create($commonAttributes + [
            'nama' => 'Lele Segar',
            'slug' => 'lele-segar',
        ]);
        Produk::create($commonAttributes + [
            'nama' => 'Mas Segar',
            'slug' => 'mas-segar',
        ]);
        Produk::create($commonAttributes + [
            'nama' => 'Nila Segar',
            'slug' => 'nila-segar',
            'foto' => 'produk/nila-asli.jpg',
        ]);

        $this->get(route('public.home'))
            ->assertOk()
            ->assertSee('src="'.asset('images/fish-fallback/lele.jpg').'"', false)
            ->assertSee('src="'.asset('images/fish-fallback/mas.jpg').'"', false)
            ->assertSee('src="'.asset('storage/produk/nila-asli.jpg').'"', false)
            ->assertSee('Foto sementara: Zahara5555 / Wikimedia Commons (CC BY-SA 4.0)')
            ->assertSee('Foto sementara: William Crochot / Wikimedia Commons (CC BY-SA 4.0)');
    }

    public function test_reviews_without_photos_show_a_real_temporary_photo_on_public_pages(): void
    {
        $kategori = Kategori::create([
            'nama' => 'Ikan Air Tawar',
            'tipe' => 'konsumsi',
        ]);
        $produk = Produk::create([
            'kategori_id' => $kategori->id,
            'nama' => 'Gurame Segar',
            'slug' => 'gurame-segar',
            'tipe_produk' => 'konsumsi',
            'satuan' => 'kg',
            'harga_jual' => 25000,
            'stok' => 5,
            'status' => true,
        ]);
        Rating::create([
            'produk_id' => $produk->id,
            'nama' => 'Pelanggan Tanpa Foto',
            'rating' => 5,
            'komentar' => 'Ikan segar dan pelayanan baik.',
            'status' => 'approved',
        ]);
        Rating::create([
            'produk_id' => $produk->id,
            'nama' => 'Pelanggan Dengan Foto',
            'rating' => 4,
            'komentar' => 'Pesanan sesuai.',
            'foto' => 'ratings/foto-asli.jpg',
            'status' => 'approved',
        ]);

        foreach ([
            route('public.home'),
            route('public.ulasan'),
            route('public.produk.detail', $produk->slug),
        ] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('src="'.asset('images/fish-fallback/gurame.jpg').'"', false)
                ->assertSee('src="'.asset('storage/ratings/foto-asli.jpg').'"', false)
                ->assertSee('Foto sementara: George Chernilevsky / Wikimedia Commons (Public domain)');
        }
    }
}
