<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountProfileUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_modal_excludes_email_and_password_fields(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.user.index'));

        $response->assertOk()
            ->assertSee('id="accountProfileModal"', false)
            ->assertDontSee('id="accountNewPassword"', false)
            ->assertDontSee('id="accountNewPasswordConfirmation"', false);

        preg_match('/<div class="modal fade" id="accountProfileModal".*?<\/div>\s*<script>/s', $response->getContent(), $matches);

        $this->assertNotEmpty($matches);
        $this->assertStringNotContainsString('name="email"', $matches[0]);
        $this->assertStringNotContainsString('name="password"', $matches[0]);
    }

    public function test_profile_update_does_not_change_email_or_password(): void
    {
        $user = User::factory()->create([
            'role' => 'kasir',
            'is_active' => true,
            'email' => 'cashier@example.com',
            'password' => 'old-password',
        ]);

        $response = $this->actingAs($user)->put(route('account.update'), [
            'name' => 'Nama Kasir Baru',
            'email' => 'changed@example.com',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ]);

        $response->assertRedirect();
        $updatedUser = $user->fresh();

        $this->assertSame('Nama Kasir Baru', $updatedUser->name);
        $this->assertSame('cashier@example.com', $updatedUser->email);
        $this->assertTrue(Hash::check('old-password', $updatedUser->password));
    }
}
