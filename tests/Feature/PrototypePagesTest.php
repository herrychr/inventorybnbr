<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrototypePagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_all_fase_2_pages_render_for_admin(): void
    {
        $admin = User::where('email', 'admin@inventori.test')->firstOrFail();

        $paths = [
            '/dashboard',
            '/items',
            '/items?type=asset&condition=baik',
            '/items/create',
            '/items/LPT-2024-0001',
            '/items/LPT-2024-0001/edit',
            '/labels',
            '/labels?items=LPT-2024-0001,ATK-2025-0001',
            '/reports',
            '/reports/assets',
            '/reports/mutations',
            '/reports/depreciation',
            '/scan',
            '/transactions',
            '/transactions?type=TRANSFER',
            '/master/locations',
            '/master/rooms',
            '/master/rooms?location=1',
            '/master/categories',
            '/master/employees',
            '/master/employees?q=budi',
            '/master/users',
            '/maintenances',
            '/maintenances?status=pending',
        ];

        foreach ($paths as $path) {
            $this->actingAs($admin)->get($path)->assertOk();
        }
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/items')->assertRedirect('/login');
    }

    public function test_login_page_renders_for_guests(): void
    {
        $this->get('/login')->assertOk();
    }

    public function test_a_scanned_code_redirects_to_the_item_detail(): void
    {
        $admin = User::where('email', 'admin@inventori.test')->firstOrFail();

        $this->actingAs($admin)
            ->get('/items/scan/LPT-2024-0001')
            ->assertRedirect(route('items.show', ['item_code' => 'LPT-2024-0001']));
    }

    public function test_an_unknown_item_returns_not_found(): void
    {
        $admin = User::where('email', 'admin@inventori.test')->firstOrFail();

        $this->actingAs($admin)->get('/items/TIDAK-ADA-0000')->assertNotFound();
    }
}
