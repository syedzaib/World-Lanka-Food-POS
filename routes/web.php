<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransferSlipController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return view('welcome');
});

// Transfer slip routes
Route::get('/transfer-slips/{transfer}', [TransferSlipController::class, 'show'])->name('transfer-slip.show');
Route::get('/transfer-slips/{transfer}/download', [TransferSlipController::class, 'downloadPdf'])->name('transfer-slip.download');

// Report routes (protected with auth middleware)
Route::middleware('auth')->group(function () {
    Route::get('/reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
    Route::get('/reports/fast-moving-products', [ReportController::class, 'fastMovingProducts'])->name('reports.fast-moving-products');
    Route::get('/reports/profit-loss', [ReportController::class, 'profitLoss'])->name('reports.profit-loss');
    Route::get('/reports/employee-activity', [ReportController::class, 'employeeActivity'])->name('reports.employee-activity');
    Route::get('/reports/payment-methods', [ReportController::class, 'paymentMethods'])->name('reports.payment-methods');
});
