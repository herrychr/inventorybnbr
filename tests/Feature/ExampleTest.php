<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_redirects_to_the_dashboard(): void
    {
        $this->get('/')->assertRedirect('/dashboard');
    }

    public function test_dashboard_requires_authentication(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_the_dashboard_renders_for_an_authenticated_user(): void
    {
        $this->seed();

        $admin = User::where('email', 'admin@inventori.test')->firstOrFail();

        $this->actingAs($admin)->get('/dashboard')->assertOk();
    }
}
