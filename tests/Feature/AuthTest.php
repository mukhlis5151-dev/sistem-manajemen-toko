<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_available_to_guests(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk ke dashboard');
    }

    public function test_valid_credentials_authenticate_and_redirect_to_dashboard(): void
    {
        $password = 'test-password';

        User::factory()->create([
            'email' => 'admin@example.com',
            'password' => Hash::make($password),
        ]);

        $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => $password,
        ])->assertRedirect('/');

        $this->assertAuthenticated();
        $this->get('/')->assertOk()->assertSee('Sistem Informasi Manajemen Toko');
    }

    public function test_invalid_credentials_do_not_authenticate(): void
    {
        User::factory()->create([
            'email' => 'admin@example.com',
            'password' => Hash::make('test-password'),
        ]);

        $this->from('/login')->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'incorrect',
        ])->assertRedirect('/login')->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_non_admin_accounts_cannot_sign_in(): void
    {
        User::factory()->create([
            'email' => 'other@example.com',
            'password' => Hash::make('test-password'),
        ]);

        $this->from('/login')->post('/login', [
            'email' => 'other@example.com',
            'password' => 'test-password',
        ])->assertRedirect('/login')->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_logout_ends_the_authenticated_session(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/logout')->assertRedirect('/login');

        $this->assertGuest();
    }
}
