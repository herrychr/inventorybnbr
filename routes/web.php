<?php

use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LabelController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Read-only item access for authenticated Admin accounts.
    Route::get('/items', [ItemController::class, 'index'])->name('items.index');
    // Keep "create" and "scan" above the dynamic {item_code} route.
    Route::get('/items/create', [ItemController::class, 'create'])
        ->middleware('role:admin')
        ->name('items.create');
    Route::get('/items/scan/{item_code}', [ItemController::class, 'scan'])
        ->middleware('role:admin')
        ->name('items.scan');
    Route::get('/items/{item_code}', [ItemController::class, 'show'])->name('items.show');

    Route::get('/maintenances', [MaintenanceController::class, 'index'])->name('maintenances.index');

    // Read-only lifecycle history for authenticated Admin accounts.
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');

    // Service reporting and updates are Admin-only.
    Route::post('/maintenances', [MaintenanceController::class, 'store'])
        ->middleware('role:admin')
        ->name('maintenances.store');

    Route::middleware('role:admin')->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/assets', [ReportController::class, 'assets'])->name('reports.assets');
        Route::get('/reports/mutations', [ReportController::class, 'mutations'])->name('reports.mutations');
        Route::get('/reports/depreciation', [ReportController::class, 'depreciation'])->name('reports.depreciation');
        Route::get('/reports/{report}/export/{format}', [ReportController::class, 'export'])
            ->whereIn('report', ['assets', 'mutations', 'depreciation'])
            ->whereIn('format', ['xlsx', 'pdf'])
            ->name('reports.export');
    });

    Route::middleware('role:admin')->group(function () {
        Route::post('/items', [ItemController::class, 'store'])->name('items.store');
        Route::get('/items/{item_code}/edit', [ItemController::class, 'edit'])->name('items.edit');
        Route::put('/items/{item_code}', [ItemController::class, 'update'])->name('items.update');
        Route::delete('/items/{item_code}', [ItemController::class, 'destroy'])->name('items.destroy');

        Route::post('/items/{item}/transfer', [TransactionController::class, 'transfer'])->name('items.transfer');
        Route::post('/items/{item}/assign', [AssignmentController::class, 'store'])->name('assignments.store');
        Route::patch('/assignments/{assignment}/return', [AssignmentController::class, 'markReturned'])->name('assignments.return');

        Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
        Route::put('/maintenances/{maintenance}', [MaintenanceController::class, 'update'])->name('maintenances.update');

        Route::get('/labels', [LabelController::class, 'index'])->name('labels.index');
        Route::post('/labels/print', [LabelController::class, 'print'])->name('labels.print');

        Route::get('/master/locations', [LocationController::class, 'index'])->name('master.locations');
        Route::post('/master/locations', [LocationController::class, 'store'])->name('master.locations.store');
        Route::put('/master/locations/{location}', [LocationController::class, 'update'])->name('master.locations.update');
        Route::delete('/master/locations/{location}', [LocationController::class, 'destroy'])->name('master.locations.destroy');

        Route::get('/master/rooms', [RoomController::class, 'index'])->name('master.rooms');
        Route::post('/master/rooms', [RoomController::class, 'store'])->name('master.rooms.store');
        Route::put('/master/rooms/{room}', [RoomController::class, 'update'])->name('master.rooms.update');
        Route::delete('/master/rooms/{room}', [RoomController::class, 'destroy'])->name('master.rooms.destroy');

        Route::get('/master/categories', [CategoryController::class, 'index'])->name('master.categories');
        Route::post('/master/categories', [CategoryController::class, 'store'])->name('master.categories.store');
        Route::put('/master/categories/{category}', [CategoryController::class, 'update'])->name('master.categories.update');
        Route::delete('/master/categories/{category}', [CategoryController::class, 'destroy'])->name('master.categories.destroy');

        Route::get('/master/employees', [EmployeeController::class, 'index'])->name('master.employees');
        Route::post('/master/employees', [EmployeeController::class, 'store'])->name('master.employees.store');
        Route::post('/master/employees/import', [EmployeeController::class, 'import'])->name('master.employees.import');
        Route::get('/master/employees/template', [EmployeeController::class, 'template'])->name('master.employees.template');
        Route::put('/master/employees/{employee}', [EmployeeController::class, 'update'])->name('master.employees.update');
        Route::delete('/master/employees/{employee}', [EmployeeController::class, 'destroy'])->name('master.employees.destroy');

        Route::get('/master/users', [UserController::class, 'index'])->name('master.users');
        Route::post('/master/users', [UserController::class, 'store'])->name('master.users.store');
        Route::put('/master/users/{user}', [UserController::class, 'update'])->name('master.users.update');
        Route::delete('/master/users/{user}', [UserController::class, 'destroy'])->name('master.users.destroy');
    });

    Route::get('/scan', [ScanController::class, 'index'])
        ->middleware('role:admin')
        ->name('scan.index');
});
