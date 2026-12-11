<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_user_can_login_with_seeded_credentials(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin@inventori.test',
            'password' => 'demo12345',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs(User::where('email', 'admin@inventori.test')->first());
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $response = $this->from('/login')->post('/login', [
            'email' => 'admin@inventori.test',
            'password' => 'password-salah',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_inactive_employee_accounts_cannot_login(): void
    {
        $response = $this->from('/login')->post('/login', [
            'email' => 'siti.finance@inventori.test',
            'password' => 'demo12345',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_authenticated_user_is_redirected_away_from_login_page(): void
    {
        $admin = User::where('email', 'admin@inventori.test')->firstOrFail();

        $this->actingAs($admin)->get('/login')->assertRedirect('/dashboard');
    }

    public function test_user_can_logout(): void
    {
        $admin = User::where('email', 'admin@inventori.test')->firstOrFail();

        $response = $this->actingAs($admin)->post('/logout');

        $response->assertRedirect('/login');
        $this->assertGuest();
    }
}
