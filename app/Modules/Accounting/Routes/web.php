<?php

use App\Modules\Accounting\Http\Controllers\ChartOfAccountsController;
use App\Modules\Accounting\Http\Controllers\ReportController;
use App\Modules\Accounting\Http\Controllers\VoucherController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('accounting')->name('accounting.')->group(function (): void {
    Route::get('/accounts', [ChartOfAccountsController::class, 'index'])
        ->middleware('permission:accounting.coa.view|accounting.coa.manage')
        ->name('accounts.index');

    Route::post('/account-groups', [ChartOfAccountsController::class, 'storeGroup'])
        ->middleware('permission:accounting.coa.manage')
        ->name('account_groups.store');

    Route::post('/accounts', [ChartOfAccountsController::class, 'storeAccount'])
        ->middleware('permission:accounting.coa.manage')
        ->name('accounts.store');

    Route::get('/vouchers', [VoucherController::class, 'index'])
        ->middleware('permission:accounting.voucher.view')
        ->name('vouchers.index');
    Route::get('/vouchers/{voucher}', [VoucherController::class, 'show'])
        ->middleware('permission:accounting.voucher.view')
        ->name('vouchers.show');
    Route::post('/vouchers/{voucher}/reverse', [VoucherController::class, 'reverse'])
        ->middleware('permission:accounting.voucher.reverse')
        ->name('vouchers.reverse');

    Route::get('/reports/ledger', [ReportController::class, 'ledger'])
        ->middleware('permission:accounting.report.ledger')
        ->name('reports.ledger');
    Route::get('/reports/trial-balance', [ReportController::class, 'trialBalance'])
        ->middleware('permission:accounting.report.trial_balance')
        ->name('reports.trial_balance');
    Route::get('/reports/income-statement', [ReportController::class, 'incomeStatement'])
        ->middleware('permission:accounting.report.income_statement')
        ->name('reports.income_statement');
});

