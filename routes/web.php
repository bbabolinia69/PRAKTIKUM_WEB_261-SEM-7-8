<?php

use App\Http\Controllers\BranchController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
Route::get('/', function () {
 return auth()->check()
 ? redirect()->route('dashboard')
 : redirect()->route('login');
});
Route::middleware(['auth', 'branch.active'])->group(function () {
 Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
 Route::post('/branch/switch', [BranchController::class, 'switch'])->name('branch.switch');
});
require __DIR__.'/auth.php';