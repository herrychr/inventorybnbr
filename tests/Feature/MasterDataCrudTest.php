<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Location;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MasterDataCrudTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->admin = User::where('email', 'admin@inventori.test')->firstOrFail();
    }

    public function test_admin_can_create_update_and_delete_a_location(): void
    {
        $this->actingAs($this->admin)
            ->post(route('master.locations.store'), [
                'name' => 'Cabang Surabaya',
                'address' => 'Jl. Basuki Rahmat No. 1, Surabaya',
            ])
            ->assertRedirect(route('master.locations'));

        $location = Location::where('name', 'Cabang Surabaya')->firstOrFail();

        $this->actingAs($this->admin)
            ->put(route('master.locations.update', $location->id), [
                'name' => 'Cabang Surabaya Pusat',
                'address' => $location->address,
            ])
            ->assertRedirect(route('master.locations'));

        $this->assertDatabaseHas('locations', ['id' => $location->id, 'name' => 'Cabang Surabaya Pusat']);

        $this->actingAs($this->admin)
            ->delete(route('master.locations.destroy', $location->id))
            ->assertRedirect(route('master.locations'));

        $this->assertDatabaseMissing('locations', ['id' => $location->id]);
    }

    public function test_admin_can_create_update_and_delete_a_room(): void
    {
        $location = Location::firstOrFail();

        $this->actingAs($this->admin)
            ->post(route('master.rooms.store'), [
                'location_id' => $location->id,
                'room_code' => 'tst-01-uji',
                'name' => 'Ruang Uji',
                'floor' => 'Lantai 1',
                'description' => 'Ruangan untuk pengujian.',
            ])
            ->assertRedirect(route('master.rooms'));

        $room = Room::where('room_code', 'TST-01-UJI')->firstOrFail();

        $this->actingAs($this->admin)
            ->put(route('master.rooms.update', $room->id), [
                'location_id' => $location->id,
                'room_code' => $room->room_code,
                'name' => 'Ruang Uji Diperbarui',
                'floor' => 'Lantai 2',
                'description' => $room->description,
            ])
            ->assertRedirect(route('master.rooms'));

        $this->assertDatabaseHas('rooms', ['id' => $room->id, 'name' => 'Ruang Uji Diperbarui']);

        $this->actingAs($this->admin)
            ->delete(route('master.rooms.destroy', $room->id))
            ->assertRedirect(route('master.rooms'));

        $this->assertDatabaseMissing('rooms', ['id' => $room->id]);
    }

    public function test_admin_can_create_update_and_delete_a_category(): void
    {
        $this->actingAs($this->admin)
            ->post(route('master.categories.store'), [
                'code' => 'uji',
                'name' => 'Kategori Uji',
                'description' => 'Kategori untuk pengujian.',
            ])
            ->assertRedirect(route('master.categories'));

        $category = Category::where('code', 'UJI')->firstOrFail();

        $this->actingAs($this->admin)
            ->put(route('master.categories.update', $category->id), [
                'code' => $category->code,
                'name' => 'Kategori Uji Diperbarui',
                'description' => $category->description,
            ])
            ->assertRedirect(route('master.categories'));

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Kategori Uji Diperbarui']);

        $this->actingAs($this->admin)
            ->delete(route('master.categories.destroy', $category->id))
            ->assertRedirect(route('master.categories'));

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_admin_can_create_update_and_delete_a_user(): void
    {
        $this->actingAs($this->admin)
            ->post(route('master.users.store'), [
                'name' => 'Pengguna Uji',
                'email' => 'pengguna.uji@inventori.test',
                'department' => 'IT Support',
                'role' => 'staff',
                'password' => 'rahasia123',
            ])
            ->assertRedirect(route('master.users'));

        $user = User::where('email', 'pengguna.uji@inventori.test')->firstOrFail();
        $this->assertTrue(Hash::check('rahasia123', $user->password));

        $this->actingAs($this->admin)
            ->put(route('master.users.update', $user->id), [
                'name' => 'Pengguna Uji Diperbarui',
                'email' => $user->email,
                'department' => 'Finance',
                'role' => 'finance',
                'password' => '',
            ])
            ->assertRedirect(route('master.users'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Pengguna Uji Diperbarui',
            'role' => 'finance',
        ]);
        $this->assertTrue(Hash::check('rahasia123', $user->fresh()->password));

        $this->actingAs($this->admin)
            ->delete(route('master.users.destroy', $user->id))
            ->assertRedirect(route('master.users'));

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_validation_rejects_duplicate_category_code(): void
    {
        $this->actingAs($this->admin)
            ->post(route('master.categories.store'), [
                'code' => 'LPT',
                'name' => 'Laptop Duplikat',
            ])
            ->assertSessionHasErrors('code');

        $this->assertSame(6, Category::count());
    }

    public function test_admin_cannot_demote_their_own_account(): void
    {
        $this->actingAs($this->admin)
            ->put(route('master.users.update', $this->admin->id), [
                'name' => $this->admin->name,
                'email' => $this->admin->email,
                'department' => $this->admin->department,
                'role' => 'staff',
                'password' => '',
            ])
            ->assertRedirect(route('master.users'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $this->admin->id, 'role' => 'admin']);
    }
}
