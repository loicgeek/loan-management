<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\HRController;
use App\Http\Controllers\RepaymentController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\OverdraftController;
use App\Http\Controllers\PasswordResetController;
use Illuminate\Support\Facades\Route;

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    
    // Password reset routes
    Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->name('password.update');
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Employee dashboard and loans
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('loans', LoanController::class)->only(['create', 'store', 'show']);

    // Overdraft routes (for employees)
    Route::get('/overdrafts/request', [OverdraftController::class, 'request'])->name('overdrafts.request');
    Route::post('/overdrafts', [OverdraftController::class, 'store'])->name('overdrafts.store');

    // Admin/HR routes
    Route::middleware(['admin_or_hr'])->group(function () {
        Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
        
        // User management (Admin only)
        Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
            Route::resource('users', UserController::class);
            Route::post('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
        });

        // HR loan management
        Route::prefix('hr')->name('hr.')->group(function () {
            Route::get('/dashboard', [HRController::class, 'dashboard'])->name('dashboard');
            Route::get('/loans', [HRController::class, 'allLoans'])->name('loans');
            Route::get('/loans/{loan}', [HRController::class, 'show'])->name('loans.show');
            Route::post('/loans/{loan}/approve', [HRController::class, 'approve'])->name('loans.approve');
            Route::post('/loans/{loan}/reject', [HRController::class, 'reject'])->name('loans.reject');
            Route::post('/loans/{loan}/request-info', [HRController::class, 'requestInfo'])->name('loans.request-info');
            
            // Repayment management
            Route::get('/repayments', [RepaymentController::class, 'index'])->name('repayments.index');
            Route::get('/repayments/overdue', [RepaymentController::class, 'overdue'])->name('repayments.overdue');
            Route::get('/repayments/export', [RepaymentController::class, 'export'])->name('repayments.export');
            Route::post('/repayments/{repayment}/mark-paid', [RepaymentController::class, 'markAsPaid'])->name('repayments.mark-paid');
            Route::post('/repayments/bulk-mark-paid', [RepaymentController::class, 'bulkMarkAsPaid'])->name('repayments.bulk-mark-paid');
            Route::post('/repayments/{repayment}/cancel', [RepaymentController::class, 'cancelPayment'])->name('repayments.cancel');
        });

        // Overdraft management
        Route::get('/overdrafts', [OverdraftController::class, 'index'])->name('overdrafts.index');
    });

    // Cashier routes
    Route::middleware(['cashier_or_admin'])->prefix('cashier')->name('cashier.')->group(function () {
        Route::get('/dashboard', [CashierController::class, 'dashboard'])->name('dashboard');
        Route::post('/search', [CashierController::class, 'search'])->name('search');
        Route::get('/withdrawals', [CashierController::class, 'withdrawals'])->name('withdrawals');
        Route::get('/withdrawals/form', [CashierController::class, 'processWithdrawal'])->name('withdrawal.form');
        Route::get('/withdrawals/history', [CashierController::class, 'history'])->name('history');
        Route::post('/process-withdrawal', [CashierController::class, 'processWithdrawal'])->name('process-withdrawal');
        Route::get('/loans/{loan}', [CashierController::class, 'show'])->name('show');
    });
});
