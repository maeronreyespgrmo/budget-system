<?php

use App\Http\Controllers\AgencyController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BudgetApprovalController;
use App\Http\Controllers\BudgetItemController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenditureController;
use App\Http\Controllers\FundReleaseController;
use App\Http\Controllers\ObligationController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('budget-items', BudgetItemController::class);
    Route::resource('approvals', BudgetApprovalController::class)->parameters(['approval' => 'budgetApproval']);
    Route::resource('fund-releases', FundReleaseController::class);
    Route::resource('obligations', ObligationController::class);
    Route::resource('expenditures', ExpenditureController::class);
    Route::resource('agencies', AgencyController::class);
    Route::resource('users', UserController::class);
    Route::resource('audit-logs', AuditLogController::class)->only(['index', 'show']);
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');
});
