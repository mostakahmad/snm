<?php

use App\Modules\CashBank\Http\Controllers\BankAccountController;
use App\Modules\CashBank\Http\Controllers\CashAccountController;
use App\Modules\CashBank\Http\Controllers\CashBankReportController;
use App\Modules\CashBank\Http\Controllers\TransferController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('cashbank')->name('cashbank.')->group(function (): void {
    Route::get('/cash-accounts', [CashAccountController::class, 'index'])
        ->middleware('permission:cashbank.cash_account.manage')
        ->name('cash_accounts.index');
    Route::post('/cash-accounts', [CashAccountController::class, 'store'])
        ->middleware('permission:cashbank.cash_account.manage')
        ->name('cash_accounts.store');

    Route::get('/bank-accounts', [BankAccountController::class, 'index'])
        ->middleware('permission:cashbank.bank_account.manage')
        ->name('bank_accounts.index');
    Route::post('/bank-accounts', [BankAccountController::class, 'store'])
        ->middleware('permission:cashbank.bank_account.manage')
        ->name('bank_accounts.store');

    Route::get('/transfers', [TransferController::class, 'index'])
        ->middleware('permission:cashbank.transfer.create')
        ->name('transfers.index');
    Route::get('/transfers/create', [TransferController::class, 'create'])
        ->middleware('permission:cashbank.transfer.create')
        ->name('transfers.create');
    Route::post('/transfers', [TransferController::class, 'store'])
        ->middleware('permission:cashbank.transfer.create')
        ->name('transfers.store');

    Route::get('/reports/cashbook', [CashBankReportController::class, 'cashbook'])
        ->middleware('permission:cashbank.report.cashbook')
        ->name('reports.cashbook');
    Route::get('/reports/bankbook', [CashBankReportController::class, 'bankbook'])
        ->middleware('permission:cashbank.report.bankbook')
        ->name('reports.bankbook');
});

