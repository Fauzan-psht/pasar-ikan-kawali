<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_notification_bell_counts_low_stock_pending_reviews_and_whatsapp_orders(): void
    {
        $admin = $this->createUser('admin');
        $kategori = Kategori::create([
            'nama' => 'Ikan Air Tawar',
            'tipe' => 'konsumsi',
        ]);
        $this->createProduct('Stok Habis', $kategori, 0, 5);
        $this->createProduct('Stok Menipis', $kategori, 3, 5);
        $this->createProduct('Stok Aman', $kategori, 10, 5);
        Rating::create([
            'nama' => 'Pembeli',
            'rating' => 5,
            'status' => 'pending',
        ]);
        Rating::create([
            'nama' => 'Pembeli Lain',
            'rating' => 4,
            'status' => 'approved',
        ]);
        $this->createOrder('ORD-WA-PENDING', 'pending_whatsapp');
        $this->createOrder('ORD-CONFIRMED', 'confirmed');

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('id="adminNotificationBell"', false)
            ->assertSee('aria-label="Notifikasi admin, 4 perlu ditindaklanjuti"', false)
            ->assertSee('data-notification-count="low-stock">2</span>', false)
            ->assertSee('data-notification-count="pending-reviews">1</span>', false)
            ->assertSee('data-notification-count="pending-whatsapp">1</span>', false)
            ->assertSee(route('admin.produk.index'))
            ->assertSee(route('admin.ulasan.index'))
            ->assertSee(route('admin.pesanan.index'));
    }

    public function test_kasir_does_not_see_admin_notifications(): void
    {
        $kasir = $this->createUser('kasir');

        $this->actingAs($kasir)
            ->get(route('kasir.dashboard'))
            ->assertOk()
            ->assertDontSee('id="adminNotificationBell"', false);
    }

    private function createUser(string $role): User
    {
        return User::create([
            'name' => ucfirst($role),
            'email' => $role.'@example.com',
            'password' => 'password',
            'role' => $role,
            'is_active' => true,
        ]);
    }

    private function createProduct(string $nama, Kategori $kategori, float $stok, float $stokMinimum): Produk
    {
        return Produk::create([
            'kategori_id' => $kategori->id,
            'nama' => $nama,
            'slug' => str()->slug($nama),
            'tipe_produk' => 'konsumsi',
            'satuan' => 'kg',
            'harga_jual' => 25000,
            'stok' => $stok,
            'stok_minimum' => $stokMinimum,
            'status' => true,
        ]);
    }

    private function createOrder(string $nomor, string $status): Pesanan
    {
        return Pesanan::create([
            'nomor' => $nomor,
            'guest_name' => 'Pembeli',
            'guest_phone' => '08123456789',
            'alamat' => 'Kawali',
            'metode_pengambilan' => 'kirim',
            'subtotal' => 25000,
            'total' => 25000,
            'status' => $status,
            'whatsapp_expires_at' => $status === 'pending_whatsapp' ? now()->addMinutes(15) : null,
        ]);
    }
}
