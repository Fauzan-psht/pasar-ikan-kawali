<?php

namespace Tests\Feature\Kasir;

use App\Models\DetailPesanan;
use App\Models\DetailTransaksi;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PelangganControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_cashier_customer_list_counts_successful_purchases_and_links_to_details(): void
    {
        $cashier = $this->createCashier();
        $customer = $this->createCustomer();
        $this->createTransaction($customer, 'paid');
        $this->createTransaction($customer, 'void');
        $this->createOrder($customer, 'completed');
        $this->createOrder($customer, 'pending_payment');

        $this->actingAs($cashier)
            ->get(route('kasir.pelanggan'))
            ->assertOk()
            ->assertSee($customer->nama)
            ->assertSee('2 Kali')
            ->assertSee('POS: 1')
            ->assertSee('Online: 1')
            ->assertSee(route('kasir.pelanggan.show', $customer), false);
    }

    public function test_cashier_can_view_customer_purchase_history_and_item_details(): void
    {
        $cashier = $this->createCashier();
        $customer = $this->createCustomer();
        $transaction = $this->createTransaction($customer, 'paid');
        DetailTransaksi::create([
            'transaksi_id' => $transaction->id,
            'nama_snapshot' => 'Ikan Nila POS',
            'qty' => 2,
            'satuan_snapshot' => 'kg',
            'harga_snapshot' => 15000,
            'subtotal' => 30000,
        ]);
        $order = $this->createOrder($customer, 'completed');
        DetailPesanan::create([
            'pesanan_id' => $order->id,
            'nama_snapshot' => 'Ikan Lele Online',
            'qty' => 1,
            'satuan_snapshot' => 'kg',
            'harga_snapshot' => 20000,
            'subtotal' => 20000,
        ]);

        $this->actingAs($cashier)
            ->get(route('kasir.pelanggan.show', $customer))
            ->assertOk()
            ->assertSee($customer->nama)
            ->assertSee('2 kali')
            ->assertSee($transaction->nomor)
            ->assertSee('Ikan Nila POS')
            ->assertSee('Ikan Lele Online')
            ->assertSee('Riwayat Belanja POS')
            ->assertSee('Riwayat Pesanan Online');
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

    private function createCustomer(): Pelanggan
    {
        return Pelanggan::create([
            'nama' => 'Aria',
            'telepon' => '081234567890',
            'alamat' => 'Pasar Kawali',
        ]);
    }

    private function createTransaction(Pelanggan $customer, string $status): Transaksi
    {
        return Transaksi::create([
            'nomor' => 'TRX-CUSTOMER-'.$customer->id.'-'.$status,
            'pelanggan_id' => $customer->id,
            'kanal' => 'pos',
            'total' => 30000,
            'bayar' => 30000,
            'kembalian' => 0,
            'status' => $status,
        ]);
    }

    private function createOrder(Pelanggan $customer, string $status): Pesanan
    {
        return Pesanan::create([
            'nomor' => 'ORD-CUSTOMER-'.$customer->id.'-'.$status,
            'pelanggan_id' => $customer->id,
            'guest_name' => $customer->nama,
            'guest_phone' => $customer->telepon,
            'alamat' => $customer->alamat,
            'metode_pengambilan' => 'ambil',
            'subtotal' => 20000,
            'total' => 20000,
            'status' => $status,
        ]);
    }
}
