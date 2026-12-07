<?php

namespace Tests\Feature\Admin;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ActivityLogControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_activity_logs_with_readable_details_and_correct_ordering_markup(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Pasar Ikan',
            'role' => 'admin',
            'is_active' => true,
        ]);

        ActivityLog::create([
            'user_id' => $admin->id,
            'aksi' => 'Hapus Produk',
            'model' => 'App\Models\Produk',
            'model_id' => 1,
            'before' => [
                'id' => 1,
                'nama' => 'Lele Segar',
                'harga_jual' => '22000.00',
                'stok' => '50.00',
                'status' => true,
            ],
            'after' => null,
            'ip' => '127.0.0.1',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.log.index'));

        $response->assertOk()
            ->assertSee('Log Aktivitas Sistem')
            ->assertSee('<th class="text-center row-number-heading">No.</th>', false)
            ->assertSee('data-order="', false)
            ->assertSee('Lele Segar')
            ->assertSee('Rp 22.000')
            ->assertSee('Tidak ada data sesudah (data dihapus).')
            ->assertDontSee('>null<', false);
    }

    public function test_activity_log_decodes_legacy_null_and_double_encoded_json_cleanly(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $log = ActivityLog::create([
            'user_id' => $admin->id,
            'aksi' => 'Update Produk',
            'model' => 'App\Models\Produk',
            'model_id' => 11,
            'before' => ['nama' => 'Gurame', 'harga_jual' => 45000],
            'after' => ['harga_jual' => 48000],
            'ip' => '127.0.0.1',
        ]);

        $this->assertNull($log->getBeforeAttribute('null'));
        $this->assertNull($log->getAfterAttribute(''));

        $response = $this->actingAs($admin)->get(route('admin.log.index'));

        $response->assertOk()
            ->assertSee('Rp 45.000')
            ->assertSee('Rp 48.000');
    }

    public function test_activity_log_renders_image_preview_when_file_exists_and_placeholder_when_missing(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('galeri/lokasi.jpg', 'fake-image-content');

        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        ActivityLog::create([
            'user_id' => $admin->id,
            'aksi' => 'Tambah Galeri',
            'model' => 'App\Models\Galeri',
            'model_id' => 1,
            'before' => null,
            'after' => [
                'judul' => 'lokasi',
                'gambar' => 'galeri/lokasi.jpg',
                'foto' => 'produk/hilang.jpg',
            ],
            'ip' => '127.0.0.1',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.log.index'));

        $response->assertOk()
            ->assertSee('<img src="'.asset('storage/galeri/lokasi.jpg').'"', false)
            ->assertSee('Gambar tidak tersedia (sudah dihapus)')
            ->assertDontSee('galeri/lokasi.jpg</a>', false);
    }
}
