<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\GoldLoanController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::get('/', fn () => view('dashboard'))->name('dashboard');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Optional: create/read personal API tokens from UI
    Route::post('/tokens', [AuthenticatedSessionController::class, 'createToken'])->name('tokens.create');

    // Customer Management
    Route::resource('customers', CustomerController::class);

    // Gold Loan Management
    Route::get('/gold-loans', [GoldLoanController::class, 'index'])->name('gold-loans.index');
    Route::get('/gold-loans/create', [GoldLoanController::class, 'create'])->name('gold-loans.create');
    Route::post('/gold-loans', [GoldLoanController::class, 'store'])->name('gold-loans.store');
    Route::get('/gold-loans/{goldLoan}', [GoldLoanController::class, 'show'])->name('gold-loans.show');

    // Ornament Management
    Route::get('/gold-loans/{goldLoan}/ornaments', [GoldLoanController::class, 'ornaments'])->name('gold-loans.ornaments');
    Route::post('/gold-loans/{goldLoan}/ornaments', [GoldLoanController::class, 'storeOrnament'])->name('gold-loans.ornaments.store');
    Route::delete('/gold-loans/{goldLoan}/ornaments/{ornament}', [GoldLoanController::class, 'deleteOrnament'])->name('gold-loans.ornaments.delete');

    // Disbursement
    Route::get('/gold-loans/{goldLoan}/disbursement', [GoldLoanController::class, 'disbursement'])->name('gold-loans.disbursement');
    Route::post('/gold-loans/{goldLoan}/disbursement', [GoldLoanController::class, 'processDisbursement'])->name('gold-loans.disbursement.process');

    // Final & Receipt
    Route::get('/gold-loans/{goldLoan}/final', [GoldLoanController::class, 'final'])->name('gold-loans.final');
    Route::get('/gold-loans/{goldLoan}/receipt', [GoldLoanController::class, 'downloadReceipt'])->name('gold-loans.receipt');

    // Repayment schedule actions
    Route::post('/repayment-schedules/{schedule}/approve', [GoldLoanController::class, 'approveRepaymentSchedule'])->name('repayment-schedules.approve');
});
