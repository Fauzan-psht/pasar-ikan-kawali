<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_user_form_includes_email_and_password_in_edit_modal(): void
    {
        $admin = $this->createAdmin();
        $user = User::factory()->create([
            'role' => 'kasir',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.user.index'));

        $response->assertOk()
            ->assertSee('id="editUserEmail'.$user->id.'"', false)
            ->assertSee('id="editUserPassword'.$user->id.'"', false);
    }

    public function test_cashier_cannot_access_admin_user_management(): void
    {
        $cashier = User::factory()->create([
            'role' => 'kasir',
            'is_active' => true,
        ]);

        $response = $this->actingAs($cashier)->get(route('admin.user.index'));

        $response->assertForbidden();
    }

    public function test_admin_can_add_user_with_email_and_password(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)
            ->from(route('admin.user.index'))
            ->post(route('admin.user.store'), [
                'name' => 'Kasir Baru',
                'email' => 'kasir.baru@example.com',
                'password' => 'secure-password',
                'role' => 'kasir',
            ]);

        $response->assertRedirect(route('admin.user.index'));
        $this->assertDatabaseHas('users', [
            'name' => 'Kasir Baru',
            'email' => 'kasir.baru@example.com',
            'role' => 'kasir',
        ]);

        $user = User::where('email', 'kasir.baru@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('secure-password', $user->password));
    }

    public function test_admin_can_update_user_email_and_password(): void
    {
        $admin = $this->createAdmin();
        $user = User::factory()->create([
            'role' => 'kasir',
            'email' => 'old.cashier@example.com',
            'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($admin)
            ->from(route('admin.user.index'))
            ->put(route('admin.user.update', $user), [
                'name' => $user->name,
                'email' => 'new.cashier@example.com',
                'role' => 'kasir',
                'password' => 'updated-password',
                'is_active' => '1',
            ]);

        $response->assertRedirect(route('admin.user.index'));
        $updatedUser = $user->fresh();

        $this->assertSame('new.cashier@example.com', $updatedUser->email);
        $this->assertNull($updatedUser->email_verified_at);
        $this->assertTrue(Hash::check('updated-password', $updatedUser->password));
    }

    public function test_admin_can_save_user_without_replacing_optional_password(): void
    {
        $admin = $this->createAdmin();
        $user = User::factory()->create([
            'role' => 'kasir',
            'email' => 'cashier@example.com',
            'password' => 'unchanged-password',
        ]);

        $response = $this->actingAs($admin)
            ->from(route('admin.user.index'))
            ->put(route('admin.user.update', $user), [
                'name' => 'Nama Kasir Diperbarui',
                'email' => 'cashier@example.com',
                'role' => 'kasir',
                'is_active' => '1',
            ]);

        $response->assertRedirect(route('admin.user.index'));
        $updatedUser = $user->fresh();

        $this->assertSame('Nama Kasir Diperbarui', $updatedUser->name);
        $this->assertTrue(Hash::check('unchanged-password', $updatedUser->password));
    }

    public function test_admin_cannot_assign_an_email_already_used_by_another_user(): void
    {
        $admin = $this->createAdmin();
        $user = User::factory()->create([
            'role' => 'kasir',
            'email' => 'cashier@example.com',
        ]);
        $otherUser = User::factory()->create([
            'email' => 'other@example.com',
        ]);

        $response = $this->actingAs($admin)
            ->from(route('admin.user.index'))
            ->put(route('admin.user.update', $user), [
                'name' => $user->name,
                'email' => $otherUser->email,
                'role' => 'kasir',
            ]);

        $response->assertRedirect(route('admin.user.index'))
            ->assertSessionHasErrors([
                'email' => 'The email has already been taken.',
            ]);
        $this->assertSame('cashier@example.com', $user->fresh()->email);
    }

    private function createAdmin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);
    }
}
