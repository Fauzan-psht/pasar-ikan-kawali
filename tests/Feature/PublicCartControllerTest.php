<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\ProfilPasar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicCartControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_benih_product_sold_by_kilogram_can_be_added_at_half_a_kilogram(): void
    {
        $produk = $this->createProduct('benih', 'kg');

        $response = $this->from(route('public.produk.detail', $produk->slug))
            ->post(route('public.cart.add'), [
                'produk_id' => $produk->id,
                'qty' => '0.5',
            ]);

        $response->assertRedirect(route('public.cart'))
            ->assertSessionHas("cart.{$produk->id}_kg.qty", 0.5)
            ->assertSessionHas("cart.{$produk->id}_kg.satuan", 'kg');
    }

    public function test_kilogram_product_detail_uses_half_a_kilogram_as_the_minimum(): void
    {
        $produk = $this->createProduct('konsumsi', 'kg');

        $response = $this->get(route('public.produk.detail', $produk->slug));

        $response->assertOk()
            ->assertSee('value="0.5" min="0.5" step="0.1"', false);
    }

    public function test_kilogram_product_cannot_be_added_below_half_a_kilogram(): void
    {
        $produk = $this->createProduct('konsumsi', 'kg');

        $response = $this->from(route('public.produk.detail', $produk->slug))
            ->post(route('public.cart.add'), [
                'produk_id' => $produk->id,
                'qty' => '0.4',
            ]);

        $response->assertRedirect(route('public.produk.detail', $produk->slug))
            ->assertSessionHasErrors([
                'qty' => 'Jumlah minimum pembelian adalah 0,5 kg.',
            ]);
        $this->assertSame([], session('cart', []));
    }

    public function test_per_piece_product_cannot_be_added_as_a_fraction(): void
    {
        $produk = $this->createProduct('benih', 'ekor');

        $response = $this->from(route('public.produk.detail', $produk->slug))
            ->post(route('public.cart.add'), [
                'produk_id' => $produk->id,
                'qty' => '0.5',
            ]);

        $response->assertRedirect(route('public.produk.detail', $produk->slug))
            ->assertSessionHasErrors([
                'qty' => 'Jumlah produk satuan ekor harus berupa bilangan bulat.',
            ]);
    }

    public function test_cart_update_rejects_less_than_half_a_kilogram(): void
    {
        $produk = $this->createProduct('benih', 'kg');
        $this->withSession([
            'cart' => [
                $produk->id.'_kg' => [
                    'produk_id' => $produk->id,
                    'nama' => $produk->nama,
                    'qty' => 1.0,
                    'harga' => $produk->harga_jual,
                    'satuan' => $produk->satuan,
                    'foto' => null,
                ],
            ],
        ]);

        $response = $this->postJson(route('public.cart.update'), [
            'id' => $produk->id.'_kg',
            'qty' => '0.4',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors([
                'qty' => 'Jumlah minimum pembelian adalah 0,5 kg.',
            ]);
        $this->assertSame(1.0, (float) session("cart.{$produk->id}_kg.qty"));
    }

    public function test_whatsapp_checkout_rejects_a_cart_quantity_below_the_minimum(): void
    {
        ProfilPasar::current()->update(['whatsapp' => '081234567890']);
        $produk = $this->createProduct('benih', 'kg');

        $response = $this->withSession([
            'cart' => [
                $produk->id => [
                    'produk_id' => $produk->id,
                    'nama' => $produk->nama,
                    'qty' => 0.4,
                    'harga' => $produk->harga_jual,
                    'satuan' => $produk->satuan,
                    'foto' => null,
                ],
            ],
        ])->postJson(route('public.cart.whatsapp.checkout'), [
            'nama' => 'Pembeli',
            'alamat' => 'Sukaratu',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['cart' => 'Data jumlah produk tidak valid.'])
            ->assertSessionHas('cart');
        $this->assertSame('10.00', $produk->fresh()->stok);
        $this->assertDatabaseCount('pesanans', 0);
    }

    public function test_whatsapp_checkout_rejects_a_cart_with_fractional_piece_quantity(): void
    {
        ProfilPasar::current()->update(['whatsapp' => '081234567890']);
        $produk = $this->createProduct('benih', 'ekor');

        $response = $this->withSession([
            'cart' => [
                $produk->id => [
                    'produk_id' => $produk->id,
                    'nama' => $produk->nama,
                    'qty' => 1.5,
                    'harga' => $produk->harga_jual,
                    'satuan' => $produk->satuan,
                    'foto' => null,
                ],
            ],
        ])->postJson(route('public.cart.whatsapp.checkout'), [
            'nama' => 'Pembeli',
            'alamat' => 'Sukaratu',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['cart' => 'Data jumlah produk tidak valid.'])
            ->assertSessionHas('cart');
        $this->assertSame('10.00', $produk->fresh()->stok);
        $this->assertDatabaseCount('pesanans', 0);
    }

    public function test_cart_page_does_not_show_the_checkout_arrow(): void
    {
        $produk = $this->createProduct('konsumsi', 'kg');
        $response = $this->withSession([
            'cart' => [
                $produk->id => [
                    'nama' => $produk->nama,
                    'qty' => 1.0,
                    'harga' => $produk->harga_jual,
                    'satuan' => $produk->satuan,
                    'foto' => null,
                ],
            ],
        ])->get(route('public.cart'));

        $response->assertOk()
            ->assertDontSee('bi-arrow-right', false);
    }

    public function test_checkout_and_floating_buttons_use_the_normalized_profile_whatsapp_number(): void
    {
        $profil = ProfilPasar::current();
        $profil->update(['whatsapp' => '081234567890']);
        $produk = $this->createProduct('konsumsi', 'kg');
        $produk->update(['foto' => 'produks/ikan-test.jpg']);

        $response = $this->withSession([
            'cart' => [
                $produk->id => [
                    'nama' => $produk->nama,
                    'qty' => 1.0,
                    'harga' => $produk->harga_jual,
                    'satuan' => $produk->satuan,
                    'foto' => 'produks/ikan-test.jpg',
                ],
            ],
        ])->get(route('public.cart'));

        $response->assertOk()
            ->assertSee('id="btnCheckoutWA"', false)
            ->assertSee('/cart/checkout/whatsapp', false)
            ->assertSee('/storage/produks/ikan-test.jpg', false)
            ->assertSee('https://wa.me/6281234567890', false);
        $this->assertSame('6281234567890', $profil->fresh()->whatsapp_url_number);
    }

    public function test_whatsapp_checkout_reserves_stock_clears_the_cart_and_builds_a_photo_preview_link(): void
    {
        $profil = ProfilPasar::current();
        $profil->update(['whatsapp' => '081234567890']);
        $produk = $this->createProduct('konsumsi', 'kg');
        $produk->forceFill([
            'diskon_tipe' => 'persen',
            'diskon_nilai' => 50,
            'diskon_kg_nilai' => 50,
        ])->save();
        $produk->update(['foto' => 'produk/ikan-nila.jpg']);

        $response = $this->withSession([
            'cart' => [
                $produk->id.'_kg' => [
                    'produk_id' => $produk->id,
                    'nama' => $produk->nama,
                    'qty' => 2,
                    'harga' => $produk->harga_jual,
                    'satuan' => 'kg',
                    'foto' => $produk->foto,
                ],
            ],
        ])->postJson(route('public.cart.whatsapp.checkout'), [
            'nama' => 'Aria',
            'alamat' => 'Sukaratu',
        ]);

        $order = Pesanan::firstOrFail();
        $response->assertOk()
            ->assertSessionMissing('cart')
            ->assertSessionHas('pending_whatsapp_order_id', $order->id);
        $this->assertSame('pending_whatsapp', $order->status);
        $this->assertSame('8.00', $produk->fresh()->stok);
        $this->assertDatabaseHas('stok_movements', [
            'produk_id' => $produk->id,
            'source_id' => $order->id,
            'tipe' => 'reservasi',
        ]);

        $whatsappUrl = $response->json('whatsapp_url');
        $this->assertStringStartsWith('https://wa.me/6281234567890?', $whatsappUrl);
        parse_str((string) parse_url($whatsappUrl, PHP_URL_QUERY), $query);
        $this->assertStringStartsWith('Halo Admin Pasar Ikan Kawali,', $query['text']);
        $this->assertStringContainsString(route('public.produk.detail', $produk->slug), $query['text']);
        $this->assertStringContainsString('Total Belanja: Rp 2.000', $query['text']);
    }

    public function test_unconfirmed_whatsapp_order_expires_and_restores_stock(): void
    {
        ProfilPasar::current()->update(['whatsapp' => '081234567890']);
        $produk = $this->createProduct('konsumsi', 'kg');
        $this->withSession($this->whatsappCart($produk))
            ->postJson(route('public.cart.whatsapp.checkout'), [
                'nama' => 'Aria',
                'alamat' => 'Sukaratu',
            ])->assertOk();

        $order = Pesanan::firstOrFail();
        $this->travel(16)->minutes();

        $this->artisan('orders:expire-whatsapp')
            ->expectsOutput('Expired 1 WhatsApp order reservation(s).')
            ->assertExitCode(0);

        $this->assertSame('expired', $order->fresh()->status);
        $this->assertSame('10.00', $produk->fresh()->stok);
        $this->assertDatabaseHas('stok_movements', [
            'produk_id' => $produk->id,
            'source_id' => $order->id,
            'tipe' => 'release',
        ]);
    }

    public function test_customer_confirmation_keeps_reserved_stock_deducted(): void
    {
        ProfilPasar::current()->update(['whatsapp' => '081234567890']);
        $produk = $this->createProduct('konsumsi', 'kg');
        $this->withSession($this->whatsappCart($produk))
            ->postJson(route('public.cart.whatsapp.checkout'), [
                'nama' => 'Aria',
                'alamat' => 'Sukaratu',
            ])->assertOk();

        $order = Pesanan::firstOrFail();
        $response = $this->postJson(route('public.cart.whatsapp.confirm'));

        $response->assertOk();
        $this->assertSame('confirmed', $order->fresh()->status);
        $this->assertSame('8.00', $produk->fresh()->stok);
    }

    public function test_checkout_failure_does_not_clear_cart_or_reserve_stock(): void
    {
        ProfilPasar::current()->update(['whatsapp' => null]);
        $produk = $this->createProduct('konsumsi', 'kg');

        $response = $this->withSession($this->whatsappCart($produk))
            ->postJson(route('public.cart.whatsapp.checkout'), [
                'nama' => 'Aria',
                'alamat' => 'Sukaratu',
            ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('whatsapp')
            ->assertSessionHas('cart');
        $this->assertSame('10.00', $produk->fresh()->stok);
        $this->assertDatabaseCount('pesanans', 0);
    }

    public function test_product_page_exposes_its_photo_for_whatsapp_link_previews(): void
    {
        $produk = $this->createProduct('konsumsi', 'kg');
        $produk->update(['foto' => 'produk/ikan-nila.jpg']);

        $this->get(route('public.produk.detail', $produk->slug))
            ->assertOk()
            ->assertSee('<meta property="og:image" content="'.asset('storage/produk/ikan-nila.jpg').'">', false);
    }

    private function createProduct(string $type, string $unit): Produk
    {
        $kategori = Kategori::create([
            'nama' => 'Kategori '.ucfirst($type),
            'tipe' => $type,
        ]);

        return Produk::create([
            'kategori_id' => $kategori->id,
            'nama' => 'Produk Test',
            'slug' => 'produk-test-'.$unit,
            'tipe_produk' => $type,
            'satuan' => $unit,
            'harga_jual' => 1000,
            'stok' => 10,
            'status' => true,
        ]);
    }

    private function whatsappCart(Produk $produk): array
    {
        return [
            'cart' => [
                $produk->id.'_kg' => [
                    'produk_id' => $produk->id,
                    'nama' => $produk->nama,
                    'qty' => 2,
                    'harga' => $produk->harga_jual,
                    'satuan' => 'kg',
                    'foto' => $produk->foto,
                ],
            ],
        ];
    }
}
