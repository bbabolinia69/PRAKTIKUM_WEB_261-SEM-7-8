<?php

use App\Http\Controllers\BranchController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\ServiceCategoryController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\BranchPriceController;

Route::get('/', function () {
 return auth()->check()
 ? redirect()->route('dashboard')
 : redirect()->route('login');
});
Route::middleware(['auth', 'branch.active'])->group(function () {
 Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
 Route::post('/branch/switch', [BranchController::class, 'switch'])->name('branch.switch');


 // Master data (owner + admin_cabang)
 Route::resource('service-categories', ServiceCategoryController::class)->except(['show']);
 Route::resource('services', ServiceController::class)->except(['show']);
 Route::resource('branch-prices', BranchPriceController::class)->except(['show']);
 Route::resource('payment-methods', PaymentMethodController::class)->except(['show']);

 // Pelanggan (kasir juga boleh)
 Route::resource('customers', CustomerController::class)->except(['show']);
});
require __DIR__.'/auth.php';