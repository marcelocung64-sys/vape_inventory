<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\RoleManagementController;
use App\Http\Controllers\UserPasswordController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/create-member', [AuthController::class, 'createMember'])->name('create-member');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Member routes (Level 4 only)
Route::middleware(['auth', 'role:4'])->prefix('member')->name('member.')->group(function () {
    Route::get('/dashboard', [MemberController::class, 'dashboard'])->name('dashboard');
});

// Inventory routes (Level 1, 2, 3 only - Members blocked)
Route::middleware(['auth', 'block.member'])->prefix('inventory')->name('inventory.')->group(function () {
    Route::get('/dashboard', [InventoryController::class, 'dashboard'])->name('dashboard');
});

// Role management routes (Level 1 only)
Route::middleware(['auth', 'role:1'])->prefix('role')->name('role.')->group(function () {
    Route::get('/create-account', [RoleManagementController::class, 'createAccountForm'])->name('create-account-form');
    Route::post('/create-account', [RoleManagementController::class, 'createAccount'])->name('create-account');
});

// Change password routes (Level 1 & 4 only)
Route::middleware(['auth', 'can.change.password'])->prefix('user')->name('user.')->group(function () {
    Route::get('/change-password', [UserPasswordController::class, 'show'])->name('change-password.form');
    Route::post('/change-password', [UserPasswordController::class, 'update'])->name('change-password');
});
