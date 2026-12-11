<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Mirror every existing login identity into the employee directory.
        $now = now();

        DB::table('users')
            ->select(['name', 'email'])
            ->orderBy('id')
            ->chunk(200, function ($users) use ($now) {
                $rows = [];

                foreach ($users as $user) {
                    $rows[] = [
                        'name' => $user->name,
                        'email' => strtolower($user->email),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                if ($rows !== []) {
                    DB::table('employees')->insertOrIgnore($rows);
                }
            });

        $employeeIdsByEmail = DB::table('employees')
            ->get(['id', 'email'])
            ->mapWithKeys(fn ($employee) => [strtolower($employee->email) => $employee->id]);

        $emailsByUserId = DB::table('users')
            ->get(['id', 'email'])
            ->mapWithKeys(fn ($user) => [$user->id => strtolower($user->email)]);

        // 2. Build the employee-based assignment table.
        Schema::create('asset_assignments_new', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained('employees')->restrictOnDelete();
            $table->date('assigned_date');
            $table->date('returned_date')->nullable();
            $table->string('condition_on_assign', 100)->nullable();
            $table->string('condition_on_return', 100)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        DB::table('asset_assignments')
            ->orderBy('id')
            ->chunk(200, function ($assignments) use ($employeeIdsByEmail, $emailsByUserId) {
                $rows = [];

                foreach ($assignments as $assignment) {
                    $email = $emailsByUserId[$assignment->user_id] ?? null;
                    $employeeId = $email !== null ? ($employeeIdsByEmail[$email] ?? null) : null;

                    if ($employeeId === null) {
                        throw new RuntimeException(
                            'Tidak dapat memetakan assignment #'.$assignment->id.' ke karyawan. Jalankan migrasi pada data yang konsisten.'
                        );
                    }

                    $rows[] = [
                        'id' => $assignment->id,
                        'item_id' => $assignment->item_id,
                        'employee_id' => $employeeId,
                        'assigned_date' => $assignment->assigned_date,
                        'returned_date' => $assignment->returned_date,
                        'condition_on_assign' => $assignment->condition_on_assign,
                        'condition_on_return' => $assignment->condition_on_return,
                        'notes' => $assignment->notes,
                        'created_at' => $assignment->created_at,
                        'updated_at' => $assignment->updated_at,
                    ];
                }

                if ($rows !== []) {
                    DB::table('asset_assignments_new')->insert($rows);
                }
            });

        // 3. Swap the tables atomically from the schema builder's perspective.
        Schema::withoutForeignKeyConstraints(function () {
            Schema::drop('asset_assignments');
            Schema::rename('asset_assignments_new', 'asset_assignments');
        });
    }

    public function down(): void
    {
        $userIdsByEmail = DB::table('users')
            ->get(['id', 'email'])
            ->mapWithKeys(fn ($user) => [strtolower($user->email) => $user->id]);

        $emailsByEmployeeId = DB::table('employees')
            ->get(['id', 'email'])
            ->mapWithKeys(fn ($employee) => [$employee->id => strtolower($employee->email)]);

        Schema::create('asset_assignments_old', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->date('assigned_date');
            $table->date('returned_date')->nullable();
            $table->string('condition_on_assign', 100)->nullable();
            $table->string('condition_on_return', 100)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        DB::table('asset_assignments')
            ->orderBy('id')
            ->chunk(200, function ($assignments) use ($userIdsByEmail, $emailsByEmployeeId) {
                $rows = [];

                foreach ($assignments as $assignment) {
                    $email = $emailsByEmployeeId[$assignment->employee_id] ?? null;
                    $userId = $email !== null ? ($userIdsByEmail[$email] ?? null) : null;

                    $rows[] = [
                        'id' => $assignment->id,
                        'item_id' => $assignment->item_id,
                        'user_id' => $userId,
                        'assigned_date' => $assignment->assigned_date,
                        'returned_date' => $assignment->returned_date,
                        'condition_on_assign' => $assignment->condition_on_assign,
                        'condition_on_return' => $assignment->condition_on_return,
                        'notes' => $assignment->notes,
                        'created_at' => $assignment->created_at,
                        'updated_at' => $assignment->updated_at,
                    ];
                }

                if ($rows !== []) {
                    DB::table('asset_assignments_old')->insert($rows);
                }
            });

        Schema::withoutForeignKeyConstraints(function () {
            Schema::drop('asset_assignments');
            Schema::rename('asset_assignments_old', 'asset_assignments');
        });
    }
};
