<?php

namespace Tests\Feature\Auth;

use App\Models\ProfilPasar;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_authenticated_admin_can_open_login_page(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get('/login');

        $response->assertOk()
            ->assertSee('Selamat datang');
    }

    public function test_login_screen_uses_the_market_profile_branding(): void
    {
        $profil = ProfilPasar::current();
        $profil->update([
            'nama' => 'Pasar Contoh',
            'logo' => 'profil/logo-contoh.webp',
        ]);

        $response = $this->get('/login');

        $response->assertStatus(200)
            ->assertSee('Pasar Contoh')
            ->assertSee(asset('storage/profil/logo-contoh.webp'));
    }

    public function test_kasir_can_authenticate_and_redirects_to_kasir_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => 'kasir',
            'is_active' => true,
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('kasir.dashboard'));
    }

    public function test_admin_login_redirects_to_admin_dashboard(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_kasir_login_redirects_to_kasir_dashboard(): void
    {
        $kasir = User::factory()->create([
            'role' => 'kasir',
            'is_active' => true,
        ]);

        $response = $this->post('/login', [
            'email' => $kasir->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($kasir);
        $response->assertRedirect(route('kasir.dashboard'));
    }

    public function test_authenticated_admin_can_sign_in_as_kasir_and_switch_dashboard(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);
        $kasir = User::factory()->create([
            'role' => 'kasir',
            'is_active' => true,
        ]);
        $this->actingAs($admin);

        $response = $this->post('/login', [
            'email' => $kasir->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($kasir);
        $response->assertRedirect(route('kasir.dashboard'));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
