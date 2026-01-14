<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\HRController;

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {
    
    // Employee routes
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/loans/create', [LoanController::class, 'create'])->name('loans.create');
    Route::post('/loans', [LoanController::class, 'store'])->name('loans.store');
    Route::get('/loans/{loan}', [LoanController::class, 'show'])->name('loans.show');

    // HR routes
    Route::middleware('can:process,App\Models\Loan')->prefix('hr')->name('hr.')->group(function () {
        Route::get('/dashboard', [HRController::class, 'dashboard'])->name('dashboard');
        Route::get('/loans', [HRController::class, 'allLoans'])->name('loans');
        Route::get('/loans/{loan}', [HRController::class, 'show'])->name('loans.show');
        Route::post('/loans/{loan}/approve', [HRController::class, 'approve'])->name('loans.approve');
        Route::post('/loans/{loan}/reject', [HRController::class, 'reject'])->name('loans.reject');
        Route::post('/loans/{loan}/request-info', [HRController::class, 'requestInfo'])->name('loans.request-info');
        
        // Repayment management routes
        Route::get('/repayments', [App\Http\Controllers\RepaymentController::class, 'index'])->name('repayments.index');
        Route::get('/repayments/overdue', [App\Http\Controllers\RepaymentController::class, 'overdue'])->name('repayments.overdue');
        Route::get('/repayments/export', [App\Http\Controllers\RepaymentController::class, 'export'])->name('repayments.export');
        Route::post('/repayments/{repayment}/mark-paid', [App\Http\Controllers\RepaymentController::class, 'markAsPaid'])->name('repayments.mark-paid');
        Route::post('/repayments/bulk-mark-paid', [App\Http\Controllers\RepaymentController::class, 'bulkMarkAsPaid'])->name('repayments.bulk-mark-paid');
        Route::post('/repayments/{repayment}/cancel', [App\Http\Controllers\RepaymentController::class, 'cancelPayment'])->name('repayments.cancel');
    });
});