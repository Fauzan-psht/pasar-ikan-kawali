<?php

namespace Tests\Feature\Kasir;

use App\Models\DetailTransaksi;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\ProfilPasar;
use App\Models\StokMovement;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PosReceiptTest extends TestCase
{
    use RefreshDatabase;

    public function test_cashier_receipt_is_a_preview_with_print_return_and_void_actions(): void
    {
        $cashier = $this->createCashier();
        $transaction = $this->createTransaction($cashier);

        $this->actingAs($cashier)
            ->get(route('kasir.pos.struk', $transaction))
            ->assertOk()
            ->assertSee($transaction->nomor)
            ->assertSee('Cetak Struk')
            ->assertSee('Kembali ke POS')
            ->assertSee('Void Transaksi')
            ->assertSee(route('kasir.pos.void', $transaction), false)
            ->assertSee('window.print()', false)
            ->assertDontSee('onload="window.print()"', false);
    }

    public function test_cashier_receipt_displays_the_configured_footer_text(): void
    {
        $cashier = $this->createCashier();
        $transaction = $this->createTransaction($cashier);
        ProfilPasar::current()->update(['footer_struk' => 'Sampai jumpa kembali.']);

        $this->actingAs($cashier)
            ->get(route('kasir.pos.struk', $transaction))
            ->assertOk()
            ->assertSee('Sampai jumpa kembali.')
            ->assertSee('Terima kasih telah berbelanja.');
    }

    public function test_cashier_can_void_their_paid_pos_transaction_and_stock_is_restored(): void
    {
        $cashier = $this->createCashier();
        $product = $this->createProduct(8);
        $transaction = $this->createTransaction($cashier, $product);

        $response = $this->actingAs($cashier)->post(route('kasir.pos.void', $transaction), [
            'void_reason' => 'Salah input jumlah',
        ]);

        $response->assertRedirect(route('kasir.pos.struk', $transaction))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('transaksis', [
            'id' => $transaction->id,
            'status' => 'void',
            'void_reason' => 'Salah input jumlah',
            'void_by' => $cashier->id,
        ]);
        $this->assertSame(10.0, (float) $product->fresh()->stok);
        $this->assertDatabaseHas('stok_movements', [
            'produk_id' => $product->id,
            'tipe' => 'void',
            'source_type' => Transaksi::class,
            'source_id' => $transaction->id,
            'user_id' => $cashier->id,
        ]);

        $this->get(route('kasir.pos.struk', $transaction))
            ->assertOk()
            ->assertSee('DIBATALKAN')
            ->assertSee('Salah input jumlah')
            ->assertDontSee('Void Transaksi');
    }

    public function test_cashier_cannot_void_another_cashiers_transaction(): void
    {
        $cashier = $this->createCashier('kasir@example.com');
        $otherCashier = $this->createCashier('kasir-lain@example.com');
        $product = $this->createProduct(8);
        $transaction = $this->createTransaction($otherCashier, $product);

        $this->actingAs($cashier)
            ->post(route('kasir.pos.void', $transaction), [
                'void_reason' => 'Salah input',
            ])
            ->assertNotFound();

        $this->assertSame('paid', $transaction->fresh()->status);
        $this->assertSame(8.0, (float) $product->fresh()->stok);
        $this->assertSame(0, StokMovement::where('source_id', $transaction->id)->where('tipe', 'void')->count());
    }

    public function test_voiding_a_transaction_twice_does_not_restore_stock_twice(): void
    {
        $cashier = $this->createCashier();
        $product = $this->createProduct(8);
        $transaction = $this->createTransaction($cashier, $product);
        $this->actingAs($cashier);

        $this->post(route('kasir.pos.void', $transaction), [
            'void_reason' => 'Salah input jumlah',
        ])->assertRedirect(route('kasir.pos.struk', $transaction));

        $this->post(route('kasir.pos.void', $transaction), [
            'void_reason' => 'Pembatalan ulang',
        ])->assertRedirect(route('kasir.pos.struk', $transaction))
            ->assertSessionHas('error');

        $this->assertSame(10.0, (float) $product->fresh()->stok);
        $this->assertSame(1, StokMovement::where('source_id', $transaction->id)->where('tipe', 'void')->count());
    }

    private function createCashier(string $email = 'kasir@example.com'): User
    {
        return User::create([
            'name' => 'Kasir',
            'email' => $email,
            'password' => 'password',
            'role' => 'kasir',
            'is_active' => true,
        ]);
    }

    private function createProduct(float $stock): Produk
    {
        $category = Kategori::create([
            'nama' => 'Ikan Konsumsi',
            'tipe' => 'konsumsi',
        ]);

        return Produk::create([
            'kategori_id' => $category->id,
            'nama' => 'Ikan Lele',
            'tipe_produk' => 'konsumsi',
            'satuan' => 'kg',
            'harga_jual' => 10000,
            'stok' => $stock,
            'status' => true,
        ]);
    }

    private function createTransaction(User $cashier, ?Produk $product = null): Transaksi
    {
        $transaction = Transaksi::create([
            'nomor' => 'TRX-'.str_replace(['@', '.'], '-', $cashier->email),
            'user_id' => $cashier->id,
            'kanal' => 'pos',
            'total' => 20000,
            'bayar' => 25000,
            'kembalian' => 5000,
            'status' => 'paid',
        ]);

        if ($product) {
            DetailTransaksi::create([
                'transaksi_id' => $transaction->id,
                'produk_id' => $product->id,
                'nama_snapshot' => $product->nama,
                'qty' => 2,
                'satuan_snapshot' => 'kg',
                'harga_snapshot' => 10000,
                'subtotal' => 20000,
            ]);
        }

        return $transaction;
    }
}
