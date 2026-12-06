<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => Auth::check() ? redirect()->route('dashboard') : redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/pos', [OrderController::class, 'pos'])->name('orders.pos')->middleware('role:admin,cashier');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store')->middleware('role:admin,cashier');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/receipt', [OrderController::class, 'receipt'])->name('orders.receipt');

    Route::resource('products', ProductController::class)->middleware('role:admin');
    Route::resource('inventory', InventoryController::class)->parameters(['inventory' => 'inventory'])->middleware('role:admin,staff');
    Route::resource('suppliers', SupplierController::class)->middleware('role:admin');
    Route::resource('staff', StaffController::class)->middleware('role:admin');
    Route::post('/staff/tasks', [StaffController::class, 'storeTask'])->name('staff.tasks.store')->middleware('role:admin');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index')->middleware('role:admin');
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index')->middleware('role:admin');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update')->middleware('role:admin');
});
