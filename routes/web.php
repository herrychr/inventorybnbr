<?php

use App\Http\Controllers\AuthDemoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LabelController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\ScanController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::get('/login', [AuthDemoController::class, 'login'])->name('login');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Keep "create" and "scan" above the dynamic {item_code} route.
Route::get('/items', [ItemController::class, 'index'])->name('items.index');
Route::get('/items/create', [ItemController::class, 'create'])->name('items.create');
Route::get('/items/scan/{item_code}', [ItemController::class, 'scan'])->name('items.scan');
Route::get('/items/{item_code}/edit', [ItemController::class, 'edit'])->name('items.edit');
Route::get('/items/{item_code}', [ItemController::class, 'show'])->name('items.show');

Route::get('/labels', [LabelController::class, 'index'])->name('labels.index');
Route::get('/scan', [ScanController::class, 'index'])->name('scan.index');

Route::get('/master/locations', [MasterDataController::class, 'locations'])->name('master.locations');
Route::get('/master/rooms', [MasterDataController::class, 'rooms'])->name('master.rooms');
Route::get('/master/categories', [MasterDataController::class, 'categories'])->name('master.categories');
Route::get('/master/users', [MasterDataController::class, 'users'])->name('master.users');

Route::get('/maintenances', [MaintenanceController::class, 'index'])->name('maintenances.index');
