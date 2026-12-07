<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QrisCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_page_shows_qris_and_hides_transfer(): void
    {
        $produk = $this->createProduct();

        $response = $this->withSession([
            'cart' => [
                $produk->id.'_kg' => [
                    'produk_id' => $produk->id,
                    'nama' => $produk->nama,
                    'qty' => 1,
                    'harga' => $produk->harga_jual,
                    'satuan' => 'kg',
                    'foto' => null,
                ],
            ],
        ])->get(route('public.checkout'));

        $response->assertOk()
            ->assertSee('value="qris"', false)
            ->assertSee('value="tunai"', false)
            ->assertDontSee('value="transfer"', false)
            ->assertSee('id="loading-overlay"', false)
            ->assertSee('sweetalert2', false);
    }

    public function test_checkout_rejects_transfer_payment_method(): void
    {
        $produk = $this->createProduct();

        $response = $this->from(route('public.checkout'))
            ->withSession([
                'cart' => [
                    $produk->id.'_kg' => [
                        'produk_id' => $produk->id,
                        'nama' => $produk->nama,
                        'qty' => 1,
                        'harga' => $produk->harga_jual,
                        'satuan' => 'kg',
                        'foto' => null,
                    ],
                ],
            ])
            ->post(route('public.checkout.process'), [
                'nama' => 'Budi',
                'whatsapp' => '08123456789',
                'metode_pengambilan' => 'ambil',
                'metode_bayar' => 'transfer',
            ]);

        $response->assertRedirect(route('public.checkout'))
            ->assertSessionHasErrors('metode_bayar');
    }

    public function test_qris_checkout_displays_qris_with_60_second_timer_and_can_confirm(): void
    {
        $produk = $this->createProduct();

        $response = $this->withSession([
            'cart' => [
                $produk->id.'_kg' => [
                    'produk_id' => $produk->id,
                    'nama' => $produk->nama,
                    'qty' => 2,
                    'harga' => $produk->harga_jual,
                    'satuan' => 'kg',
                    'foto' => null,
                ],
            ],
        ])->post(route('public.checkout.process'), [
            'nama' => 'Budi',
            'whatsapp' => '08123456789',
            'metode_pengambilan' => 'ambil',
            'metode_bayar' => 'qris',
        ]);

        $pesanan = Pesanan::firstOrFail();

        $response->assertRedirect(route('public.checkout.success', $pesanan->nomor));
        $this->assertSame('pending_payment', $pesanan->status);
        $this->assertSame('8.00', $produk->fresh()->stok);

        $successPage = $this->get(route('public.checkout.success', $pesanan->nomor));
        $successPage->assertOk()
            ->assertSee('images/qris-pasar.png.jpeg', false)
            ->assertSee('id="qrisCountdown"', false)
            ->assertSee('00:60', false);

        $confirmResponse = $this->postJson(route('public.checkout.confirm_qris', $pesanan->nomor));
        $confirmResponse->assertOk()
            ->assertJson([
                'success' => true,
                'status' => 'confirmed',
            ]);

        $this->assertSame('confirmed', $pesanan->fresh()->status);
        $this->assertSame('paid', $pesanan->payments()->first()->status);
    }

    public function test_qris_order_expires_and_restores_stock_after_timeout(): void
    {
        $produk = $this->createProduct();

        $this->withSession([
            'cart' => [
                $produk->id.'_kg' => [
                    'produk_id' => $produk->id,
                    'nama' => $produk->nama,
                    'qty' => 2,
                    'harga' => $produk->harga_jual,
                    'satuan' => 'kg',
                    'foto' => null,
                ],
            ],
        ])->post(route('public.checkout.process'), [
            'nama' => 'Siti',
            'whatsapp' => '08123456780',
            'metode_pengambilan' => 'ambil',
            'metode_bayar' => 'qris',
        ]);

        $pesanan = Pesanan::firstOrFail();
        $this->assertSame('8.00', $produk->fresh()->stok);

        $expireResponse = $this->postJson(route('public.checkout.expire', $pesanan->nomor));
        $expireResponse->assertOk()
            ->assertJson(['status' => 'expired']);

        $this->assertSame('expired', $pesanan->fresh()->status);
        $this->assertSame('10.00', $produk->fresh()->stok);
    }

    public function test_track_order_page_loads(): void
    {
        $this->get(route('public.track'))->assertOk();
    }

    private function createProduct(): Produk
    {
        $kategori = Kategori::create([
            'nama' => 'Ikan Konsumsi',
            'tipe' => 'konsumsi',
        ]);

        return Produk::create([
            'kategori_id' => $kategori->id,
            'nama' => 'Ikan Nila Segar',
            'slug' => 'ikan-nila-segar',
            'tipe_produk' => 'konsumsi',
            'satuan' => 'kg',
            'harga_jual' => 35000,
            'stok' => 10,
            'status' => true,
        ]);
    }
}
