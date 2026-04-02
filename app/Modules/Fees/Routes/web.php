<?php

use App\Modules\Fees\Http\Controllers\FeeBillController;
use App\Modules\Fees\Http\Controllers\FeeCategoryController;
use App\Modules\Fees\Http\Controllers\FeePaymentController;
use App\Modules\Fees\Http\Controllers\GuardianFeeController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('fees')->name('fees.')->group(function (): void {
    Route::get('/categories', [FeeCategoryController::class, 'index'])
        ->middleware('permission:fees.category.manage')
        ->name('categories.index');
    Route::post('/categories', [FeeCategoryController::class, 'store'])
        ->middleware('permission:fees.category.manage')
        ->name('categories.store');

    Route::get('/bills', [FeeBillController::class, 'index'])
        ->middleware('permission:fees.bill.view')
        ->name('bills.index');
    Route::get('/bills/create', [FeeBillController::class, 'create'])
        ->middleware('permission:fees.bill.create')
        ->name('bills.create');
    Route::post('/bills', [FeeBillController::class, 'store'])
        ->middleware('permission:fees.bill.create')
        ->name('bills.store');
    Route::get('/bills/{bill}', [FeeBillController::class, 'show'])
        ->middleware('permission:fees.bill.view')
        ->name('bills.show');
    Route::post('/bills/{bill}/issue', [FeeBillController::class, 'issue'])
        ->middleware('permission:fees.bill.issue')
        ->name('bills.issue');
    Route::post('/bills/{bill}/void', [FeeBillController::class, 'voidBill'])
        ->middleware('permission:fees.bill.void')
        ->name('bills.void');

    Route::get('/payments/create', [FeePaymentController::class, 'create'])
        ->middleware('permission:fees.payment.create')
        ->name('payments.create');
    Route::post('/payments', [FeePaymentController::class, 'store'])
        ->middleware('permission:fees.payment.create')
        ->name('payments.store');
    Route::get('/payments/{payment}', [FeePaymentController::class, 'show'])
        ->middleware('permission:fees.payment.view')
        ->name('payments.show');
    Route::post('/payments/{payment}/reverse', [FeePaymentController::class, 'reverse'])
        ->middleware('permission:fees.payment.reverse')
        ->name('payments.reverse');
});

Route::middleware(['web', 'auth', 'role:guardian'])->prefix('guardian/fees')->name('guardian.fees.')->group(function (): void {
    Route::get('/', [GuardianFeeController::class, 'index'])->name('index');
    Route::get('/students/{student}', [GuardianFeeController::class, 'student'])->name('student');
});
