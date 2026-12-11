<?php

namespace Tests\Feature;

use App\Models\AssetAssignment;
use App\Models\Employee;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeCrudTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->admin = User::where('email', 'admin@inventori.test')->firstOrFail();
    }

    public function test_admin_can_create_update_and_delete_an_employee(): void
    {
        $this->actingAs($this->admin)
            ->post(route('master.employees.store'), [
                'name' => 'Karyawan Uji',
                'email' => 'karyawan.uji@inventori.test',
            ])
            ->assertRedirect(route('master.employees'));

        $employee = Employee::where('email', 'karyawan.uji@inventori.test')->firstOrFail();

        $this->actingAs($this->admin)
            ->put(route('master.employees.update', $employee->id), [
                'name' => 'Karyawan Uji Diperbarui',
                'email' => 'karyawan.uji@inventori.test',
            ])
            ->assertRedirect(route('master.employees'));

        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'name' => 'Karyawan Uji Diperbarui',
        ]);

        $this->actingAs($this->admin)
            ->delete(route('master.employees.destroy', $employee->id))
            ->assertRedirect(route('master.employees'));

        $this->assertDatabaseMissing('employees', ['id' => $employee->id]);
    }

    public function test_employee_email_must_be_unique(): void
    {
        $this->actingAs($this->admin)
            ->post(route('master.employees.store'), [
                'name' => 'Duplikat',
                'email' => 'budi.it@inventori.test',
            ])
            ->assertSessionHasErrors('email');

        $this->assertSame(1, Employee::where('email', 'budi.it@inventori.test')->count());
    }

    public function test_employee_with_assignment_history_cannot_be_deleted(): void
    {
        $employee = Employee::where('email', 'budi.it@inventori.test')->firstOrFail();

        $this->assertTrue(AssetAssignment::where('employee_id', $employee->id)->exists());

        $this->actingAs($this->admin)
            ->delete(route('master.employees.destroy', $employee->id))
            ->assertRedirect(route('master.employees'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('employees', ['id' => $employee->id]);
    }

    public function test_employee_assignment_modal_uses_employee_records(): void
    {
        $item = Item::where('item_code', 'MEB-2022-0001')->firstOrFail();
        $employee = Employee::where('email', 'andi.ops@inventori.test')->firstOrFail();

        $this->actingAs($this->admin)
            ->get(route('items.show', ['item_code' => $item->item_code]))
            ->assertOk()
            ->assertSee($employee->email);
    }

    public function test_non_admin_cannot_manage_employees(): void
    {
        $staff = User::where('email', 'budi.it@inventori.test')->firstOrFail();

        $this->actingAs($staff)->get(route('master.employees'))->assertForbidden();
        $this->actingAs($staff)
            ->post(route('master.employees.store'), [
                'name' => 'Tidak Boleh',
                'email' => 'tidak.boleh@inventori.test',
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('employees', ['email' => 'tidak.boleh@inventori.test']);
    }
}
