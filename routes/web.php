<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\SavingsController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

// 1. PUBLIC ROUTES
Route::get('/', [HomeController::class, 'index'])->name('home');

// 2. USER AUTHENTICATION (Breeze)
require __DIR__.'/auth.php';

// 3. USER DASHBOARD & BANKING
// 'auth' defaults to the 'web' guard.
Route::middleware(['auth'])->name('user.')->group(function () {
    
    Route::get('/dashboard', [UserController::class, 'index'])->name('dashboard');
    
    // Banking Actions
    Route::get('/deposit', [UserController::class, 'showDeposit'])->name('deposit');
    Route::post('/deposit', [UserController::class, 'handleDeposit'])->name('deposit.handle');
    Route::get('/withdraw', [UserController::class, 'showWithdraw'])->name('withdraw');
    Route::post('/withdraw', [UserController::class, 'handleWithdraw'])->name('withdraw.handle');
    Route::get('/statement', [UserController::class, 'showStatement'])->name('statement');
    Route::get('/transactions/pdf/{type}', [UserController::class, 'downloadPdf'])->name('transactions.pdf');

    // Savings
   
});

// 4. ADMIN SECTION
Route::prefix('admin')->name('admin.')->group(function () {
   Route::get('/', function () {
        return redirect()->route('admin.login');
    });
    // Guest Admin Routes
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    });

    // Authenticated Admin Routes
    Route::middleware('auth:admin')->group(function () {
       
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/users', [AdminDashboardController::class, 'users'])->name('users.index');
        Route::get('/users/{id}', [AdminDashboardController::class, 'showUser'])->name('users.show');
        Route::post('/users/approve/{id}', [AdminDashboardController::class, 'approve'])->name('approve');
        Route::post('/users/deny/{id}', [AdminDashboardController::class, 'deny'])->name('deny');

        Route::delete('/users/{id}', [AdminDashboardController::class, 'destroyUser'])->name('users.destroy');
        Route::get('/transactions', [AdminDashboardController::class, 'transactions'])->name('transactions');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    });
});