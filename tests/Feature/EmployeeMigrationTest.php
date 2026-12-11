<?php

namespace Tests\Feature;

use App\Models\AssetAssignment;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class EmployeeMigrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_assignment_data_is_preserved_when_moving_between_users_and_employees(): void
    {
        $this->seed();

        $migration = require database_path('migrations/2026_12_12_000003_move_asset_assignments_to_employees.php');

        $employee = Employee::where('email', 'budi.it@inventori.test')->firstOrFail();
        $user = User::where('email', 'budi.it@inventori.test')->firstOrFail();
        $assignment = AssetAssignment::where('employee_id', $employee->id)->firstOrFail();
        $assignmentId = $assignment->id;
        $countBefore = AssetAssignment::count();

        $migration->down();

        $this->assertTrue(Schema::hasColumn('asset_assignments', 'user_id'));
        $this->assertFalse(Schema::hasColumn('asset_assignments', 'employee_id'));
        $this->assertDatabaseHas('asset_assignments', [
            'id' => $assignmentId,
            'user_id' => $user->id,
        ]);

        $migration->up();

        $this->assertTrue(Schema::hasColumn('asset_assignments', 'employee_id'));
        $this->assertFalse(Schema::hasColumn('asset_assignments', 'user_id'));
        $this->assertSame($countBefore, AssetAssignment::count());
        $this->assertDatabaseHas('asset_assignments', [
            'id' => $assignmentId,
            'employee_id' => $employee->id,
        ]);
    }
}
