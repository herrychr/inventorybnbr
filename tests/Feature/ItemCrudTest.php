<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\ItemCodeSequence;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ItemCrudTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected Category $category;

    protected Room $room;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->admin = User::where('email', 'admin@inventori.test')->firstOrFail();
        $this->category = Category::where('code', 'LPT')->firstOrFail();
        $this->room = Room::where('room_code', 'HQ-03-IT')->firstOrFail();
    }

    protected function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Laptop Uji',
            'serial_number' => 'SN-UJI-001',
            'category_id' => $this->category->id,
            'room_id' => $this->room->id,
            'item_type' => 'asset',
            'stock' => 1,
            'min_stock' => 0,
            'unit' => 'Unit',
            'item_condition' => 'baik',
            'purchase_date' => '2026-01-15',
            'price' => 10000000,
            'useful_life_months' => 24,
            'salvage_value' => 1000000,
            'depreciation_method' => 'straight_line',
            'notes' => 'Barang untuk pengujian.',
        ], $overrides);
    }

    public function test_item_seeder_populates_the_code_sequence_counters(): void
    {
        $this->assertDatabaseHas('item_code_sequences', [
            'category_id' => $this->category->id,
            'year' => 2024,
            'last_sequence' => 2,
        ]);

        $this->assertDatabaseHas('item_code_sequences', [
            'category_id' => $this->category->id,
            'year' => 2025,
            'last_sequence' => 3,
        ]);

        $this->assertGreaterThan(0, ItemCodeSequence::count());
    }

    public function test_admin_can_create_an_item_with_a_generated_code(): void
    {
        $response = $this->actingAs($this->admin)->post('/items', $this->payload());

        $item = Item::where('name', 'Laptop Uji')->firstOrFail();

        $response->assertRedirect(route('items.show', ['item_code' => $item->item_code]));
        $this->assertMatchesRegularExpression('/^LPT-\d{4}-\d{4}$/', $item->item_code);
        $this->assertDatabaseHas('items', [
            'id' => $item->id,
            'category_id' => $this->category->id,
            'room_id' => $this->room->id,
            'item_type' => 'asset',
        ]);
    }

    public function test_generated_codes_increment_per_category_and_year(): void
    {
        $year = now()->year;

        $this->actingAs($this->admin)->post('/items', $this->payload())->assertRedirect();
        $this->actingAs($this->admin)->post('/items', $this->payload([
            'name' => 'Laptop Uji Kedua',
            'serial_number' => 'SN-UJI-002',
        ]))->assertRedirect();

        $codes = Item::where('name', 'like', 'Laptop Uji%')->orderBy('id')->pluck('item_code')->all();

        $this->assertSame('LPT-'.$year.'-0001', $codes[0]);
        $this->assertSame('LPT-'.$year.'-0002', $codes[1]);
    }

    public function test_admin_can_update_an_item_without_changing_its_code(): void
    {
        $this->actingAs($this->admin)->post('/items', $this->payload())->assertRedirect();

        $item = Item::where('name', 'Laptop Uji')->firstOrFail();
        $originalCode = $item->item_code;

        $this->actingAs($this->admin)
            ->put(route('items.update', ['item_code' => $originalCode]), $this->payload([
                'name' => 'Laptop Uji Diperbarui',
                'item_condition' => 'rusak_ringan',
            ]))
            ->assertRedirect(route('items.show', ['item_code' => $originalCode]));

        $item->refresh();

        $this->assertSame($originalCode, $item->item_code);
        $this->assertSame('Laptop Uji Diperbarui', $item->name);
        $this->assertSame('rusak_ringan', $item->item_condition);
    }

    public function test_admin_can_soft_delete_an_item(): void
    {
        $this->actingAs($this->admin)->post('/items', $this->payload())->assertRedirect();

        $item = Item::where('name', 'Laptop Uji')->firstOrFail();

        $this->actingAs($this->admin)
            ->delete(route('items.destroy', ['item_code' => $item->item_code]))
            ->assertRedirect(route('items.index'));

        $this->assertSoftDeleted('items', ['id' => $item->id]);
    }

    public function test_validation_rejects_salvage_value_above_price(): void
    {
        $this->actingAs($this->admin)
            ->post('/items', $this->payload([
                'name' => 'Barang Tidak Valid',
                'serial_number' => null,
                'salvage_value' => 12000000,
            ]))
            ->assertSessionHasErrors('salvage_value');

        $this->assertDatabaseMissing('items', ['name' => 'Barang Tidak Valid']);
    }

    public function test_non_admin_cannot_create_or_update_items(): void
    {
        $staff = User::where('email', 'budi.it@inventori.test')->firstOrFail();

        $this->actingAs($staff)->post('/items', $this->payload())->assertForbidden();

        $this->actingAs($staff)
            ->put(route('items.update', ['item_code' => 'LPT-2024-0001']), $this->payload())
            ->assertForbidden();

        $this->assertDatabaseMissing('items', ['name' => 'Laptop Uji']);
    }
}
