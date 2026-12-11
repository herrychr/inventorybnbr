<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LabelController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ScanController;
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

    // Read-only item access is available to every role.
    Route::get('/items', [ItemController::class, 'index'])->name('items.index');
    // Keep "create" and "scan" above the dynamic {item_code} route.
    Route::get('/items/create', [ItemController::class, 'create'])
        ->middleware('role:admin')
        ->name('items.create');
    Route::get('/items/scan/{item_code}', [ItemController::class, 'scan'])->name('items.scan');
    Route::get('/items/{item_code}', [ItemController::class, 'show'])->name('items.show');

    Route::get('/maintenances', [MaintenanceController::class, 'index'])->name('maintenances.index');

    Route::middleware('role:admin')->group(function () {
        Route::post('/items', [ItemController::class, 'store'])->name('items.store');
        Route::get('/items/{item_code}/edit', [ItemController::class, 'edit'])->name('items.edit');
        Route::put('/items/{item_code}', [ItemController::class, 'update'])->name('items.update');
        Route::delete('/items/{item_code}', [ItemController::class, 'destroy'])->name('items.destroy');

        Route::get('/labels', [LabelController::class, 'index'])->name('labels.index');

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

        Route::get('/master/users', [UserController::class, 'index'])->name('master.users');
        Route::post('/master/users', [UserController::class, 'store'])->name('master.users.store');
        Route::put('/master/users/{user}', [UserController::class, 'update'])->name('master.users.update');
        Route::delete('/master/users/{user}', [UserController::class, 'destroy'])->name('master.users.destroy');
    });

    Route::get('/scan', [ScanController::class, 'index'])
        ->middleware('role:admin,staff')
        ->name('scan.index');
});
