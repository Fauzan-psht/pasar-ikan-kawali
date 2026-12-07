<?php

namespace Tests\Feature\Admin;

use App\Models\Galeri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GaleriControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_delete_gallery_and_its_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);
        $galeri = Galeri::create([
            'judul' => 'Lokasi Pasar',
            'gambar' => 'galeri/lokasi.jpg',
        ]);
        Storage::disk('public')->put($galeri->gambar, 'fake-image-content');

        $response = $this->actingAs($admin)
            ->from(route('admin.galeri.index'))
            ->delete(route('admin.galeri.destroy', $galeri));

        $response->assertRedirect(route('admin.galeri.index'));
        $this->assertDatabaseMissing('galeris', ['id' => $galeri->id]);
        Storage::disk('public')->assertMissing('galeri/lokasi.jpg');
    }

    public function test_admin_cannot_delete_gallery_when_its_image_cannot_be_removed(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);
        $galeri = Galeri::create([
            'judul' => 'Lokasi Pasar',
            'gambar' => 'galeri/lokasi.jpg',
        ]);
        Storage::disk('public')->makeDirectory($galeri->gambar);

        $response = $this->actingAs($admin)
            ->from(route('admin.galeri.index'))
            ->delete(route('admin.galeri.destroy', $galeri));

        $response->assertRedirect(route('admin.galeri.index'))
            ->assertSessionHas('error', 'Foto galeri gagal dihapus. Data galeri tetap disimpan.');
        $this->assertDatabaseHas('galeris', [
            'id' => $galeri->id,
            'gambar' => 'galeri/lokasi.jpg',
        ]);
        $this->assertTrue(Storage::disk('public')->directoryExists($galeri->gambar));
    }

    public function test_admin_is_warned_when_old_gallery_image_remains_after_replacement(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);
        $galeri = Galeri::create([
            'judul' => 'Lokasi Pasar',
            'gambar' => 'galeri/lokasi-lama.jpg',
        ]);
        Storage::disk('public')->makeDirectory($galeri->gambar);

        $response = $this->actingAs($admin)
            ->from(route('admin.galeri.index'))
            ->put(route('admin.galeri.update', $galeri), [
                'judul' => 'Lokasi Pasar',
                'deskripsi' => 'Lokasi pasar ikan',
                'gambar' => UploadedFile::fake()->image('lokasi-baru.jpg'),
                'urutan' => 0,
                'status' => 1,
            ]);

        $response->assertRedirect(route('admin.galeri.index'))
            ->assertSessionHas('error', 'Galeri berhasil diperbarui, tetapi foto lama gagal dihapus dari penyimpanan.');
        $this->assertNotSame('galeri/lokasi-lama.jpg', $galeri->fresh()->gambar);
        $this->assertTrue(Storage::disk('public')->directoryExists('galeri/lokasi-lama.jpg'));
    }
}
