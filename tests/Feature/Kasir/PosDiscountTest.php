<?php

namespace Tests\Feature\Kasir;

use App\Models\Kategori;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PosDiscountTest extends TestCase
{
    use RefreshDatabase;

    public function test_pos_catalog_displays_the_base_price_and_keeps_cashier_discount_input(): void
    {
        $cashier = $this->createCashier();
        $this->createProductWithLegacyDiscount();
        Pelanggan::create([
            'nama' => 'Budi Ikan',
            'telepon' => '081234567890',
        ]);

        $this->actingAs($cashier)
            ->get(route('kasir.pos'))
            ->assertOk()
            ->assertSee('Rp 10.000')
            ->assertDontSee('Rp 5.000')
            ->assertSee('placeholder="diskon"', false)
            ->assertSee('tabindex="0"', false)
            ->assertSee('id="inputPelanggan"', false)
            ->assertSee('id="selectedPelangganId"', false)
            ->assertSee('Budi Ikan')
            ->assertSee('081234567890')
            ->assertDontSee('<select id="selectPelanggan"', false)
            ->assertSee('Uang Diterima (Rp)')
            ->assertSee('Catatan transaksi')
            ->assertDontSee('Notes transaksi');
    }

    public function test_product_discount_is_not_applied_when_cashier_does_not_enter_a_discount(): void
    {
        $cashier = $this->createCashier();
        $product = $this->createProductWithLegacyDiscount();

        $response = $this->actingAs($cashier)->postJson(route('kasir.pos.store'), [
            'items' => [
                ['id' => $product->id, 'qty' => 1, 'satuan' => 'kg'],
            ],
            'bayar' => 10000,
        ]);

        $response->assertOk()->assertJsonPath('success', true);
        $transaction = Transaksi::with('details')->firstOrFail();
        $detail = $transaction->details->firstOrFail();

        $this->assertEquals(10000, (float) $transaction->total);
        $this->assertEquals(10000, (float) $detail->harga_snapshot);
        $this->assertEquals(0, (float) $detail->diskon_nilai_snapshot);
    }

    public function test_cashier_discount_is_applied_to_the_selected_product_only(): void
    {
        $cashier = $this->createCashier();
        $product = $this->createProductWithLegacyDiscount();

        $response = $this->actingAs($cashier)->postJson(route('kasir.pos.store'), [
            'items' => [
                [
                    'id' => $product->id,
                    'qty' => 2,
                    'satuan' => 'kg',
                    'diskon_tipe' => 'nominal',
                    'diskon_nilai' => 2500,
                ],
            ],
            'bayar' => 20000,
        ]);

        $response->assertOk()->assertJsonPath('success', true);
        $transaction = Transaksi::with('details')->firstOrFail();
        $detail = $transaction->details->firstOrFail();

        $this->assertEquals(15000, (float) $transaction->total);
        $this->assertEquals(7500, (float) $detail->harga_snapshot);
        $this->assertEquals(2500, (float) $detail->diskon_nilai_snapshot);
        $this->assertSame('nominal', $detail->diskon_tipe_snapshot);
        $this->assertEquals(20000, (float) $transaction->bayar);
        $this->assertEquals(5000, (float) $transaction->kembalian);
    }

    public function test_qris_payment_completes_without_cash_amount_and_records_the_total(): void
    {
        $cashier = $this->createCashier();
        $product = $this->createProductWithLegacyDiscount();

        $response = $this->actingAs($cashier)->postJson(route('kasir.pos.store'), [
            'items' => [
                ['id' => $product->id, 'qty' => 2, 'satuan' => 'kg'],
            ],
            'payment_method' => 'qris',
        ]);

        $response->assertOk()->assertJsonPath('success', true);
        $transaction = Transaksi::with('details')->firstOrFail();

        $this->assertSame('QRIS', $transaction->payment_method);
        $this->assertSame('paid', $transaction->payment_status);
        $this->assertSame('paid', $transaction->status);
        $this->assertEquals(20000, (float) $transaction->total);
        $this->assertEquals(20000, (float) $transaction->bayar);
        $this->assertEquals(0, (float) $transaction->kembalian);
        $this->assertEquals(8, (float) $product->fresh()->stok);
        $this->assertCount(1, $transaction->details);
    }

    public function test_cash_payment_with_insufficient_amount_does_not_create_transaction_or_reduce_stock(): void
    {
        $cashier = $this->createCashier();
        $product = $this->createProductWithLegacyDiscount();

        $response = $this->actingAs($cashier)->postJson(route('kasir.pos.store'), [
            'items' => [
                ['id' => $product->id, 'qty' => 1, 'satuan' => 'kg'],
            ],
            'payment_method' => 'tunai',
            'bayar' => 0,
        ]);

        $response->assertUnprocessable()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Uang bayar kurang dari total tagihan.');

        $this->assertDatabaseCount('transaksis', 0);
        $this->assertEquals(10, (float) $product->fresh()->stok);
    }

    private function createCashier(): User
    {
        return User::create([
            'name' => 'Kasir',
            'email' => 'kasir@example.com',
            'password' => 'password',
            'role' => 'kasir',
            'is_active' => true,
        ]);
    }

    private function createProductWithLegacyDiscount(): Produk
    {
        $category = Kategori::create([
            'nama' => 'Ikan Konsumsi',
            'tipe' => 'konsumsi',
        ]);

        $product = Produk::create([
            'kategori_id' => $category->id,
            'nama' => 'Ikan Lele',
            'tipe_produk' => 'konsumsi',
            'satuan' => 'kg',
            'harga_jual' => 10000,
            'stok' => 10,
            'status' => true,
        ]);

        $product->forceFill([
            'diskon_tipe' => 'persen',
            'diskon_nilai' => 50,
            'diskon_kg_nilai' => 50,
        ])->save();

        return $product;
    }
}
