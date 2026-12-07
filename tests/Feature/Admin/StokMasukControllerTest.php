<?php

namespace Tests\Feature\Admin;

use App\Models\DetailStokMasuk;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\StokMasuk;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StokMasukControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_stock_receipt_form_exposes_the_products_current_purchase_price(): void
    {
        $admin = $this->createAdmin();
        $this->createProduct();

        $this->actingAs($admin)
            ->get(route('admin.stok.create'))
            ->assertOk()
            ->assertSee('class="form-control stok-produk-search"', false)
            ->assertSee('Nila Segar')
            ->assertSee('28000')
            ->assertDontSee('name="items[0][produk_id]" class="form-select', false);
    }

    public function test_stock_receipt_subtotal_is_saved_as_the_quantity_times_rupiah_price(): void
    {
        $admin = $this->createAdmin();
        $supplier = Supplier::create([
            'nama' => 'Supplier Kawali',
            'status' => true,
        ]);
        $product = $this->createProduct();

        $response = $this->actingAs($admin)->post(route('admin.stok.store'), [
            'supplier_id' => $supplier->id,
            'tanggal' => '2026-12-03',
            'items' => [
                [
                    'produk_id' => $product->id,
                    'qty' => 100,
                    'harga_modal' => 28000,
                ],
            ],
        ]);

        $response->assertRedirect(route('admin.stok.index'));
        $this->assertDatabaseHas('detail_stok_masuks', [
            'produk_id' => $product->id,
            'qty' => 100,
            'harga_modal' => 28000,
            'subtotal' => 2800000,
        ]);
        $this->assertSame('105.00', $product->fresh()->stok);
    }

    public function test_stock_receipt_detail_displays_whole_quantity_without_trailing_decimals(): void
    {
        $admin = $this->createAdmin();
        $supplier = Supplier::create([
            'nama' => 'Supplier Kawali',
            'status' => true,
        ]);
        $product = $this->createProduct();
        $stockReceipt = StokMasuk::create([
            'supplier_id' => $supplier->id,
            'user_id' => $admin->id,
            'nomor' => 'SM-TEST-001',
            'tanggal' => '2026-12-03',
            'status' => 'posted',
        ]);
        DetailStokMasuk::create([
            'stok_masuk_id' => $stockReceipt->id,
            'produk_id' => $product->id,
            'qty' => 100,
            'harga_modal' => 28000,
            'subtotal' => 2800000,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.stok.show', $stockReceipt))
            ->assertOk()
            ->assertSee('100 kg')
            ->assertDontSee('100.00 kg')
            ->assertSee('Rp 2.800.000');
    }

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => 'admin',
            'is_active' => true,
        ]);
    }

    private function createProduct(): Produk
    {
        $category = Kategori::create([
            'nama' => 'Ikan Konsumsi',
            'tipe' => 'konsumsi',
        ]);

        return Produk::create([
            'kategori_id' => $category->id,
            'nama' => 'Nila Segar',
            'tipe_produk' => 'konsumsi',
            'satuan' => 'kg',
            'harga_jual' => 32000,
            'harga_modal' => 28000,
            'stok' => 5,
            'status' => true,
        ]);
    }
}
