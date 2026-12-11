<?php

namespace Tests\Feature;

use App\Models\Location;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    protected function user(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    public function test_finance_can_read_assets_and_service_but_not_manage_them(): void
    {
        $finance = $this->user('siti.finance@inventori.test');

        $this->actingAs($finance)->get('/dashboard')->assertOk();
        $this->actingAs($finance)->get('/items')->assertOk();
        $this->actingAs($finance)->get('/items/LPT-2024-0001')->assertOk();
        $this->actingAs($finance)->get('/maintenances')->assertOk();
        $this->actingAs($finance)->get('/transactions')->assertOk();
        $this->actingAs($finance)->get('/reports')->assertOk();
        $this->actingAs($finance)->get('/reports/depreciation')->assertOk();

        $this->actingAs($finance)->get('/master/locations')->assertForbidden();
        $this->actingAs($finance)->get('/items/create')->assertForbidden();
        $this->actingAs($finance)->get('/labels')->assertForbidden();
        $this->actingAs($finance)->get('/scan')->assertForbidden();
        $this->actingAs($finance)
            ->post('/transactions', [
                'stock_item_id' => 1,
                'stock_type' => 'IN',
                'stock_quantity' => 1,
            ])
            ->assertForbidden();
    }

    public function test_staff_can_scan_and_view_assets_but_not_manage_master_data(): void
    {
        $staff = $this->user('budi.it@inventori.test');

        $this->actingAs($staff)->get('/dashboard')->assertOk();
        $this->actingAs($staff)->get('/items')->assertOk();
        $this->actingAs($staff)->get('/scan')->assertOk();
        $this->actingAs($staff)->get('/maintenances')->assertOk();
        $this->actingAs($staff)->get('/transactions')->assertOk();

        $this->actingAs($staff)->get('/master/users')->assertForbidden();
        $this->actingAs($staff)->get('/items/create')->assertForbidden();
        $this->actingAs($staff)->get('/labels')->assertForbidden();
        $this->actingAs($staff)->get('/reports')->assertForbidden();
    }

    public function test_admin_can_access_every_protected_area(): void
    {
        $admin = $this->user('admin@inventori.test');

        foreach (['/master/locations', '/master/rooms', '/master/categories', '/master/users', '/items/create', '/labels', '/scan', '/reports', '/reports/depreciation'] as $path) {
            $this->actingAs($admin)->get($path)->assertOk();
        }
    }

    public function test_finance_cannot_submit_master_data_changes(): void
    {
        $finance = $this->user('siti.finance@inventori.test');

        $this->actingAs($finance)
            ->post('/master/locations', ['name' => 'Lokasi Ilegal'])
            ->assertForbidden();

        $this->assertDatabaseMissing('locations', ['name' => 'Lokasi Ilegal']);
        $this->assertSame(3, Location::count());
    }
}
