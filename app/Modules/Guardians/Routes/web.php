<?php

use App\Modules\Guardians\Http\Controllers\GuardianController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('guardians')->name('guardians.')->group(function (): void {
    Route::get('/', [GuardianController::class, 'index'])->middleware('permission:guardians.guardian.view')->name('index');
    Route::get('/create', [GuardianController::class, 'create'])->middleware('permission:guardians.guardian.create')->name('create');
    Route::post('/', [GuardianController::class, 'store'])->middleware('permission:guardians.guardian.create')->name('store');
    Route::get('/{guardian}', [GuardianController::class, 'show'])->middleware('permission:guardians.guardian.view')->name('show');
    Route::get('/{guardian}/edit', [GuardianController::class, 'edit'])->middleware('permission:guardians.guardian.update')->name('edit');
    Route::put('/{guardian}', [GuardianController::class, 'update'])->middleware('permission:guardians.guardian.update')->name('update');

    Route::post('/{guardian}/link-student', [GuardianController::class, 'linkStudent'])
        ->middleware('permission:guardians.guardian.link_student')
        ->name('link_student');

    Route::post('/{guardian}/unlink-student', [GuardianController::class, 'unlinkStudent'])
        ->middleware('permission:guardians.guardian.link_student')
        ->name('unlink_student');
});

