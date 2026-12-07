<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountProfileUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_modal_does_not_expose_email_or_password_fields(): void
    {
        $cashier = User::factory()->create([
            'role' => 'kasir',
            'is_active' => true,
        ]);

        $response = $this->actingAs($cashier)->get(route('kasir.dashboard'));

        $response->assertOk()
            ->assertSee('id="accountProfileModal"', false)
            ->assertDontSee('type="email" name="email" class="form-control', false)
            ->assertDontSee('id="accountNewPassword"', false)
            ->assertDontSee('id="accountNewPasswordConfirmation"', false);
    }

    public function test_profile_update_only_changes_profile_information(): void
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
