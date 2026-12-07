<?php

namespace Tests\Feature\Admin;

use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupplierControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_supplier_page_with_floating_modal_and_required_markers(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get(route('admin.supplier.index'));

        $response->assertOk()
            ->assertSee('Kelola Supplier')
            ->assertSee('id="createSupplierModal"', false)
            ->assertSee('data-digits-only', false)
            ->assertSee('maxlength="13"', false)
            ->assertSee('Nama Supplier <span class="text-danger">*</span>', false)
            ->assertSee('Nomor Telepon <span class="text-danger">*</span>', false);
    }

    public function test_supplier_store_requires_nama_and_numeric_phone_max_13_digits(): void
    {
        $admin = $this->createAdmin();

        $invalidResponse = $this->actingAs($admin)
            ->from(route('admin.supplier.index'))
            ->post(route('admin.supplier.store'), [
                'nama' => '',
                'telepon' => '0812-abc',
            ]);

        $invalidResponse->assertRedirect(route('admin.supplier.index'))
            ->assertSessionHasErrors([
                'nama' => 'Nama supplier wajib diisi.',
                'telepon' => 'Nomor telepon hanya boleh berisi angka dan maksimal 13 digit.',
            ]);

        $tooLongResponse = $this->actingAs($admin)
            ->from(route('admin.supplier.index'))
            ->post(route('admin.supplier.store'), [
                'nama' => 'Supplier Test',
                'telepon' => '08123456789012',
            ]);

        $tooLongResponse->assertRedirect(route('admin.supplier.index'))
            ->assertSessionHasErrors([
                'telepon' => 'Nomor telepon hanya boleh berisi angka dan maksimal 13 digit.',
            ]);

        $validResponse = $this->actingAs($admin)
            ->from(route('admin.supplier.index'))
            ->post(route('admin.supplier.store'), [
                'nama' => 'Supplier Kawali',
                'telepon' => '0812345678901',
                'alamat' => 'Kawali, Ciamis',
            ]);

        $validResponse->assertRedirect(route('admin.supplier.index'));
        $this->assertDatabaseHas('suppliers', [
            'nama' => 'Supplier Kawali',
            'telepon' => '0812345678901',
        ]);
    }

    public function test_supplier_update_validates_required_nama_and_numeric_phone(): void
    {
        $admin = $this->createAdmin();
        $supplier = Supplier::create([
            'nama' => 'Supplier Lama',
            'telepon' => '08123456789',
            'alamat' => 'Ciamis',
            'status' => true,
        ]);

        $invalidResponse = $this->actingAs($admin)
            ->from(route('admin.supplier.index'))
            ->put(route('admin.supplier.update', $supplier), [
                'nama' => 'Supplier Baru',
                'telepon' => '0265-123456',
            ]);

        $invalidResponse->assertRedirect(route('admin.supplier.index'))
            ->assertSessionHasErrors('telepon');

        $validResponse = $this->actingAs($admin)
            ->from(route('admin.supplier.index'))
            ->put(route('admin.supplier.update', $supplier), [
                'nama' => 'Supplier Baru',
                'telepon' => '081234567890',
                'alamat' => 'Kawali',
                'status' => '1',
            ]);

        $validResponse->assertRedirect(route('admin.supplier.index'));
        $this->assertDatabaseHas('suppliers', [
            'id' => $supplier->id,
            'nama' => 'Supplier Baru',
            'telepon' => '081234567890',
        ]);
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
}
