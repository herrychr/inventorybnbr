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

    public function test_admin_can_access_every_protected_area(): void
    {
        $admin = $this->user('admin@inventori.test');

        $paths = [
            '/dashboard',
            '/items',
            '/items/create',
            '/labels',
            '/scan',
            '/transactions',
            '/maintenances',
            '/reports',
            '/reports/assets',
            '/reports/mutations',
            '/reports/depreciation',
            '/master/locations',
            '/master/rooms',
            '/master/categories',
            '/master/employees',
            '/master/users',
        ];

        foreach ($paths as $path) {
            $this->actingAs($admin)->get($path)->assertOk();
        }
    }

    public function test_inactive_finance_and_staff_accounts_cannot_access_admin_areas(): void
    {
        $finance = $this->user('siti.finance@inventori.test');
        $staff = $this->user('budi.it@inventori.test');

        foreach ([$finance, $staff] as $user) {
            $this->assertFalse($user->isActive());

            foreach (['/reports', '/scan', '/master/employees', '/master/users', '/labels'] as $path) {
                $this->actingAs($user)->get($path)->assertForbidden();
            }

            $this->actingAs($user)
                ->post('/master/locations', ['name' => 'Lokasi Ilegal'])
                ->assertForbidden();
        }

        $this->assertDatabaseMissing('locations', ['name' => 'Lokasi Ilegal']);
        $this->assertSame(3, Location::count());
    }

    public function test_admin_can_manage_master_data_and_lifecycle_writes(): void
    {
        $admin = $this->user('admin@inventori.test');

        $this->actingAs($admin)
            ->post('/master/locations', ['name' => 'Cabang Uji'])
            ->assertRedirect(route('master.locations'));

        $this->assertDatabaseHas('locations', ['name' => 'Cabang Uji']);
    }
}
