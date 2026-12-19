<?php

use App\Http\Controllers\BranchController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\ServiceCategoryController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\BranchPriceController;

use App\Http\Controllers\OrderController;

use App\Http\Controllers\ProductionController;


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

//  orders
Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
Route::get('/orders/{order}/print', [OrderController::class, 'print'])->name('orders.print');

// produck
Route::get('/production', [ProductionController::class, 'index'])->name('production.index');
Route::get('/production/orders/{order}', [ProductionController::class, 'show'])->name('production.show');
Route::post('/production/orders/{order}/items/{item}/advance', [ProductionController::class, 'advance'])->name('production.advance');
Route::post('/production/orders/{order}/items/{item}/regress', [ProductionController::class, 'regress'])->name('production.regress');
Route::post('/production/orders/{order}/handover', [ProductionController::class, 'handover'])->name('production.handover');

});
require __DIR__.'/auth.php';