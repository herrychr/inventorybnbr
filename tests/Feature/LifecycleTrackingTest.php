<?php

namespace Tests\Feature;

use App\Models\AssetAssignment;
use App\Models\AssetMaintenance;
use App\Models\Employee;
use App\Models\InventoryTransaction;
use App\Models\Item;
use App\Models\Room;
use App\Models\ScanLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LifecycleTrackingTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $staff;

    protected User $finance;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->admin = User::where('email', 'admin@inventori.test')->firstOrFail();
        $this->staff = User::where('email', 'budi.it@inventori.test')->firstOrFail();
        $this->finance = User::where('email', 'siti.finance@inventori.test')->firstOrFail();
    }

    protected function item(string $code): Item
    {
        return Item::where('item_code', $code)->firstOrFail();
    }

    public function test_admin_can_transfer_an_item_and_a_transaction_is_recorded(): void
    {
        $item = $this->item('LPT-2024-0002');
        $fromRoomId = $item->room_id;
        $toRoom = Room::where('room_code', 'HQ-03-IT')->firstOrFail();

        $this->actingAs($this->admin)
            ->post(route('items.transfer', $item->id), [
                'transfer_room_id' => $toRoom->id,
                'transfer_date' => '2026-12-11',
                'transfer_notes' => 'Dipindahkan ke ruang IT.',
            ])
            ->assertRedirect(route('items.show', ['item_code' => 'LPT-2024-0002']));

        $this->assertSame($toRoom->id, $item->fresh()->room_id);
        $this->assertDatabaseHas('inventory_transactions', [
            'item_id' => $item->id,
            'user_id' => $this->admin->id,
            'from_room_id' => $fromRoomId,
            'to_room_id' => $toRoom->id,
            'transaction_type' => 'TRANSFER',
            'quantity' => 1,
        ]);
    }

    public function test_transfer_to_the_same_room_is_rejected(): void
    {
        $item = $this->item('LPT-2024-0002');
        $transactionsBefore = InventoryTransaction::count();

        $this->actingAs($this->admin)
            ->post(route('items.transfer', $item->id), [
                'transfer_room_id' => $item->room_id,
                'transfer_date' => '2026-12-11',
            ])
            ->assertSessionHasErrors('transfer_room_id');

        $this->assertSame($item->room_id, $item->fresh()->room_id);
        $this->assertSame($transactionsBefore, InventoryTransaction::count());
    }

    public function test_stock_in_out_and_adjustment_update_the_consumable_stock(): void
    {
        $item = $this->item('ATK-2025-0001');
        $initialStock = $item->stock;

        $this->actingAs($this->admin)->post(route('transactions.store'), [
            'stock_item_id' => $item->id,
            'stock_type' => 'IN',
            'stock_quantity' => 5,
            'stock_date' => '2026-12-11',
            'stock_notes' => 'Pembelian tambahan.',
            'redirect_to' => 'transactions',
        ])->assertRedirect(route('transactions.index'));

        $this->assertSame($initialStock + 5, $item->fresh()->stock);
        $this->assertDatabaseHas('inventory_transactions', [
            'item_id' => $item->id,
            'transaction_type' => 'IN',
            'quantity' => 5,
            'from_room_id' => null,
        ]);

        $this->actingAs($this->admin)->post(route('transactions.store'), [
            'stock_item_id' => $item->id,
            'stock_type' => 'OUT',
            'stock_quantity' => 3,
            'stock_date' => '2026-12-11',
            'stock_notes' => 'Pemakaian.',
        ])->assertRedirect();

        $this->assertSame($initialStock + 2, $item->fresh()->stock);
        $this->assertDatabaseHas('inventory_transactions', [
            'item_id' => $item->id,
            'transaction_type' => 'OUT',
            'quantity' => 3,
            'to_room_id' => null,
        ]);

        $this->actingAs($this->admin)->post(route('transactions.store'), [
            'stock_item_id' => $item->id,
            'stock_type' => 'ADJUSTMENT',
            'stock_quantity' => 7,
            'stock_date' => '2026-12-11',
            'stock_notes' => 'Hasil stock opname.',
        ])->assertRedirect();

        $this->assertSame(7, $item->fresh()->stock);
        $this->assertDatabaseHas('inventory_transactions', [
            'item_id' => $item->id,
            'transaction_type' => 'ADJUSTMENT',
            'quantity' => 7,
        ]);
    }

    public function test_out_transaction_cannot_exceed_the_available_stock(): void
    {
        $item = $this->item('ATK-2025-0003');
        $stockBefore = $item->stock;

        $this->actingAs($this->admin)->post(route('transactions.store'), [
            'stock_item_id' => $item->id,
            'stock_type' => 'OUT',
            'stock_quantity' => $stockBefore + 10,
            'stock_date' => '2026-12-11',
        ])->assertSessionHasErrors('stock_quantity');

        $this->assertSame($stockBefore, $item->fresh()->stock);
    }

    public function test_stock_transactions_are_rejected_for_asset_items(): void
    {
        $item = $this->item('LPT-2024-0001');

        $this->actingAs($this->admin)->post(route('transactions.store'), [
            'stock_item_id' => $item->id,
            'stock_type' => 'IN',
            'stock_quantity' => 1,
            'stock_date' => '2026-12-11',
        ])->assertSessionHasErrors('stock_item_id');
    }

    public function test_assignment_and_return_lifecycle(): void
    {
        $item = $this->item('MEB-2022-0001');
        $employee = Employee::where('email', 'budi.it@inventori.test')->firstOrFail();
        $otherEmployee = Employee::where('email', 'siti.finance@inventori.test')->firstOrFail();

        $this->actingAs($this->admin)
            ->post(route('assignments.store', $item->id), [
                'assign_employee_id' => $employee->id,
                'assign_date' => '2026-12-01',
                'assign_condition' => 'baik',
                'assign_notes' => 'Untuk workstation baru.',
            ])
            ->assertRedirect(route('items.show', ['item_code' => $item->item_code]));

        $assignment = AssetAssignment::where('item_id', $item->id)->whereNull('returned_date')->firstOrFail();

        $this->assertSame($employee->id, $assignment->employee_id);

        $this->actingAs($this->admin)
            ->post(route('assignments.store', $item->id), [
                'assign_employee_id' => $otherEmployee->id,
                'assign_date' => '2026-12-02',
                'assign_condition' => 'baik',
            ])
            ->assertSessionHasErrors('assign_employee_id');

        $this->actingAs($this->admin)
            ->patch(route('assignments.return', $assignment->id), [
                'return_date' => '2026-12-10',
                'return_condition' => 'rusak_ringan',
                'return_notes' => 'Ada lecet pada permukaan meja.',
            ])
            ->assertRedirect(route('items.show', ['item_code' => $item->item_code]));

        $assignment->refresh();

        $this->assertSame('2026-12-10', $assignment->returned_date->toDateString());
        $this->assertSame('rusak_ringan', $assignment->condition_on_return);
        $this->assertStringContainsString('Pengembalian:', $assignment->notes);
        $this->assertSame('rusak_ringan', $item->fresh()->item_condition);

        $this->actingAs($this->admin)
            ->patch(route('assignments.return', $assignment->id), [
                'return_date' => '2026-12-11',
                'return_condition' => 'baik',
            ])
            ->assertSessionHasErrors('return_date');
    }

    public function test_return_date_cannot_precede_the_assigned_date(): void
    {
        $assignment = AssetAssignment::where('item_id', $this->item('LPT-2024-0002')->id)
            ->whereNull('returned_date')
            ->firstOrFail();

        $this->actingAs($this->admin)
            ->patch(route('assignments.return', $assignment->id), [
                'return_date' => '2000-01-01',
                'return_condition' => 'baik',
            ])
            ->assertSessionHasErrors('return_date');

        $this->assertNull($assignment->fresh()->returned_date);
    }

    public function test_admin_can_report_service_and_complete_it(): void
    {
        $item = $this->item('MEB-2022-0001');

        $this->actingAs($this->admin)
            ->post(route('maintenances.store'), [
                'maintenance_item_id' => $item->id,
                'service_date' => '2026-12-01',
                'service_status' => 'pending',
                'service_issue' => 'Permukaan meja retak.',
                'service_vendor' => 'Tukang Kayu Mandiri',
                'service_cost' => 150000,
                'redirect_to' => 'maintenances',
            ])
            ->assertRedirect(route('maintenances.index'));

        $maintenance = AssetMaintenance::where('item_id', $item->id)
            ->where('issue_description', 'Permukaan meja retak.')
            ->firstOrFail();

        $this->assertSame($this->admin->id, $maintenance->reported_by);
        $this->assertSame('pending', $maintenance->status);
        $this->assertSame('rusak_ringan', $item->fresh()->item_condition);

        $this->actingAs($this->admin)
            ->put(route('maintenances.update', $maintenance->id), [
                'update_service_date' => '2026-12-01',
                'update_completion_date' => '2026-12-05',
                'update_vendor_name' => 'Tukang Kayu Mandiri',
                'update_issue_description' => 'Permukaan meja retak.',
                'update_action_taken' => 'Permukaan diampelas dan dilapisi ulang.',
                'update_cost' => 175000,
                'update_status' => 'completed',
            ])
            ->assertRedirect(route('maintenances.index'));

        $maintenance->refresh();

        $this->assertSame('completed', $maintenance->status);
        $this->assertSame('2026-12-05', $maintenance->completion_date->toDateString());
        $this->assertSame('baik', $item->fresh()->item_condition);
    }

    public function test_completed_service_requires_a_completion_date(): void
    {
        $maintenance = AssetMaintenance::firstOrFail();

        $this->actingAs($this->admin)
            ->put(route('maintenances.update', $maintenance->id), [
                'update_service_date' => $maintenance->service_date->toDateString(),
                'update_completion_date' => null,
                'update_vendor_name' => $maintenance->vendor_name,
                'update_issue_description' => $maintenance->issue_description,
                'update_action_taken' => $maintenance->action_taken,
                'update_cost' => $maintenance->cost,
                'update_status' => 'completed',
            ])
            ->assertSessionHasErrors('update_completion_date');
    }

    public function test_non_admin_cannot_report_service(): void
    {
        $item = $this->item('MEB-2022-0001');

        $this->actingAs($this->finance)
            ->post(route('maintenances.store'), [
                'maintenance_item_id' => $item->id,
                'service_date' => '2026-12-01',
                'service_status' => 'pending',
                'service_issue' => 'Coba lapor.',
                'service_cost' => 0,
            ])
            ->assertForbidden();
    }

    public function test_staff_and_finance_cannot_manage_lifecycle_writes(): void
    {
        $item = $this->item('MEB-2022-0001');
        $toRoom = Room::where('room_code', 'HQ-03-IT')->firstOrFail();

        foreach ([$this->staff, $this->finance] as $user) {
            $this->actingAs($user)
                ->post(route('items.transfer', $item->id), [
                    'transfer_room_id' => $toRoom->id,
                    'transfer_date' => '2026-12-11',
                ])
                ->assertForbidden();

            $this->actingAs($user)
                ->post(route('assignments.store', $item->id), [
                    'assign_employee_id' => Employee::firstOrFail()->id,
                    'assign_date' => '2026-12-11',
                    'assign_condition' => 'baik',
                ])
                ->assertForbidden();

            $this->actingAs($user)
                ->post(route('transactions.store'), [
                    'stock_item_id' => $this->item('ATK-2025-0001')->id,
                    'stock_type' => 'IN',
                    'stock_quantity' => 1,
                    'stock_date' => '2026-12-11',
                ])
                ->assertForbidden();
        }
    }

    public function test_scan_route_records_a_scan_log(): void
    {
        $item = $this->item('LPT-2024-0001');

        $this->actingAs($this->admin)
            ->get(route('items.scan', ['item_code' => $item->item_code]))
            ->assertRedirect(route('items.show', ['item_code' => $item->item_code]));

        $this->assertDatabaseHas('scan_logs', [
            'item_id' => $item->id,
            'user_id' => $this->admin->id,
        ]);

        $this->assertSame(1, ScanLog::where('item_id', $item->id)->count());
    }

    public function test_transactions_page_is_readable_by_admin(): void
    {
        $this->actingAs($this->admin)->get('/transactions')->assertOk();
    }
}
