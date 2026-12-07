<?php

namespace Tests\Feature;

use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPelangganDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_customer_page_shows_customer_totals_and_detail_history(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => 'admin',
            'is_active' => true,
        ]);
        $pelanggan = Pelanggan::create([
            'nama' => 'Makmur',
            'telepon' => '0813822479569',
            'email' => 'makmur@example.com',
            'alamat' => 'Jl. Pasar Kawali',
        ]);
        Transaksi::create([
            'nomor' => 'TRX-DETAIL-001',
            'pelanggan_id' => $pelanggan->id,
            'kanal' => 'pos',
            'total' => 75000,
            'bayar' => 100000,
            'kembalian' => 25000,
            'status' => 'paid',
        ]);
        Pesanan::create([
            'nomor' => 'ORD-DETAIL-001',
            'pelanggan_id' => $pelanggan->id,
            'guest_name' => 'Makmur',
            'guest_phone' => '0813822479569',
            'alamat' => 'Jl. Pasar Kawali',
            'metode_pengambilan' => 'ambil',
            'subtotal' => 50000,
            'total' => 50000,
            'status' => 'completed',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.pelanggan.index'));

        $response->assertOk()
            ->assertSee('Makmur')
            ->assertSee('Rp 75.000')
            ->assertSee('Rp 50.000')
            ->assertSee('1 Kali')
            ->assertSee('Detail Pelanggan')
            ->assertSee('TRX-DETAIL-001')
            ->assertSee('ORD-DETAIL-001')
            ->assertSee('Riwayat POS')
            ->assertSee('Pesanan Online');
    }
}
