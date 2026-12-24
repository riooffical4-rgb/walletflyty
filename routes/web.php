<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\TopUpController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\WithdrawalController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\BankAccountController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'account.active'])->group(function () {
    
    // Dashboard Utama
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Group Wallet & Transaksi (Butuh Wallet Aktif)
    Route::middleware('wallet.active')->prefix('wallet')->name('wallet.')->group(function () {
        
        // Halaman Utama Wallet
        Route::get('/', [WalletController::class, 'show'])->name('show');

        // Top Up
        Route::get('/top-up', [TopUpController::class, 'create'])->name('top-up.create');
        Route::post('/top-up', [TopUpController::class, 'store'])->name('top-up.store');

        // Transfer
        Route::get('/transfer', [TransferController::class, 'create'])->name('transfer.create');
        Route::post('/transfer', [TransferController::class, 'store'])->name('transfer.store');

        // Withdrawal
        
        // Bank Accounts
        Route::get('/bank-accounts', [BankAccountController::class, 'index'])->name('bank-accounts.index');
        Route::post('/bank-accounts', [BankAccountController::class, 'store'])->name('bank-accounts.store');
        Route::put('/bank-accounts/{bankAccount}/set-primary', [BankAccountController::class, 'setPrimary'])->name('bank-accounts.set-primary');
        Route::delete('/bank-accounts/{bankAccount}', [BankAccountController::class, 'destroy'])->name('bank-accounts.destroy');

        // Transaction History & Detail
        Route::get('/history', [TransactionController::class, 'index'])->name('history');
        Route::get('/transaction/{reference_code}', [TransactionController::class, 'show'])->name('transaction.show');
    });

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    // Profile (Bawaan Breeze)
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [\App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin', 'account.active'])->prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
    // User Management
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
    
    // Wallet Management
    Route::get('/wallets', [\App\Http\Controllers\Admin\WalletController::class, 'index'])->name('wallets.index');
    Route::put('/wallets/{wallet}/toggle-status', [\App\Http\Controllers\Admin\WalletController::class, 'toggleStatus'])->name('wallets.toggle-status');
    
    // Verification
    Route::get('/top-ups', [\App\Http\Controllers\Admin\TopUpController::class, 'index'])->name('top-ups.index');
    Route::post('/top-ups/{topUp}/approve', [\App\Http\Controllers\Admin\TopUpController::class, 'approve'])->name('top-ups.approve');
    Route::post('/top-ups/{topUp}/reject', [\App\Http\Controllers\Admin\TopUpController::class, 'reject'])->name('top-ups.reject');
    
    
    // Transactions
    Route::get('/transactions', [\App\Http\Controllers\Admin\TransactionController::class, 'index'])->name('transactions.index');
});

require __DIR__.'/auth.php';
