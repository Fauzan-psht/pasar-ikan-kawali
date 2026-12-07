<?php

namespace Tests\Feature\Kasir;

use App\Models\DetailTransaksi;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransaksiControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_cashier_transaction_list_links_to_detail_and_receipt(): void
    {
        $cashier = $this->createCashier('kasir@example.com');
        $transaction = $this->createTransaction($cashier);

        $this->actingAs($cashier)
            ->get(route('kasir.transaksi'))
            ->assertOk()
            ->assertSee('<th class="row-number-heading text-center">No.</th>', false)
            ->assertSee('<a href="'.route('kasir.transaksi.show', $transaction).'" class="transaction-number-link"', false)
            ->assertSee('Detail')
            ->assertSee('Struk')
            ->assertSee(route('kasir.transaksi.show', $transaction), false)
            ->assertSee(route('kasir.pos.struk', $transaction), false);
    }

    public function test_cashier_transaction_history_displays_jakarta_local_time(): void
    {
        $cashier = $this->createCashier('kasir@example.com');
        $transaction = $this->createTransaction($cashier);
        $transaction->forceFill([
            'created_at' => '2026-12-05 02:43:25',
            'updated_at' => '2026-12-05 02:43:25',
        ])->save();

        $this->actingAs($cashier)
            ->get(route('kasir.transaksi'))
            ->assertOk()
            ->assertSee('05 Dec 2026, 09:43');
    }

    public function test_cashier_can_view_their_transaction_details(): void
    {
        $cashier = $this->createCashier('kasir@example.com');
        $transaction = $this->createTransaction($cashier);
        DetailTransaksi::create([
            'transaksi_id' => $transaction->id,
            'nama_snapshot' => 'Nila Segar',
            'qty' => 2,
            'satuan_snapshot' => 'kg',
            'harga_snapshot' => 25000,
            'subtotal' => 50000,
            'harga_asli_snapshot' => 30000,
            'diskon_nilai_snapshot' => 5000,
            'diskon_tipe_snapshot' => 'nominal',
            'harga_modal_snapshot' => 18000,
        ]);

        $this->actingAs($cashier)
            ->get(route('kasir.transaksi.show', $transaction))
            ->assertOk()
            ->assertSee($transaction->nomor)
            ->assertSee('Nila Segar')
            ->assertSee('2 kg')
            ->assertSee('Rp 50.000')
            ->assertSee('Rp 30.000');
    }

    public function test_cashier_cannot_view_another_cashiers_transaction_details(): void
    {
        $cashier = $this->createCashier('kasir@example.com');
        $otherCashier = $this->createCashier('kasir-lain@example.com');
        $transaction = $this->createTransaction($otherCashier);

        $this->actingAs($cashier)
            ->get(route('kasir.transaksi.show', $transaction))
            ->assertNotFound();
    }

    public function test_guest_is_redirected_to_login_from_transaction_details(): void
    {
        $cashier = $this->createCashier('kasir@example.com');
        $transaction = $this->createTransaction($cashier);

        $this->get(route('kasir.transaksi.show', $transaction))
            ->assertRedirect(route('login'));
    }

    private function createCashier(string $email): User
    {
        return User::create([
            'name' => 'Kasir',
            'email' => $email,
            'password' => 'password',
            'role' => 'kasir',
            'is_active' => true,
        ]);
    }

    private function createTransaction(User $cashier): Transaksi
    {
        return Transaksi::create([
            'nomor' => 'TRX-'.str_replace(['@', '.'], '-', $cashier->email),
            'user_id' => $cashier->id,
            'kanal' => 'pos',
            'total' => 50000,
            'bayar' => 60000,
            'kembalian' => 10000,
            'status' => 'paid',
        ]);
    }
}
