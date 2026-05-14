<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    DashboardController,
    RoomController,
    TenantController,
    LeaseController,
    PaymentController,
    UtilityController,
    ExpenseController,
};

Route::get('/', fn() => redirect()->route('dashboard'));
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('rooms',     RoomController::class);
Route::resource('tenants',   TenantController::class);
Route::resource('leases',    LeaseController::class);
Route::resource('payments',  PaymentController::class);
Route::resource('utilities', UtilityController::class);
Route::resource('expenses',  ExpenseController::class);