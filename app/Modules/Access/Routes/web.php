<?php

use App\Modules\Access\Http\Controllers\PanelController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function (): void {
    Route::get('/app', [PanelController::class, 'home'])->name('app.home');

    Route::get('/owner', [PanelController::class, 'owner'])
        ->middleware('role:owner|super_admin')
        ->name('panel.owner');

    Route::get('/accountant', [PanelController::class, 'accountant'])
        ->middleware('role:accountant|super_admin')
        ->name('panel.accountant');

    Route::get('/cashier', [PanelController::class, 'cashier'])
        ->middleware('role:cashier|super_admin')
        ->name('panel.cashier');

    Route::get('/guardian', [PanelController::class, 'guardian'])
        ->middleware('role:guardian|super_admin')
        ->name('panel.guardian');

    Route::get('/employee', [PanelController::class, 'employee'])
        ->middleware('role:employee|super_admin')
        ->name('panel.employee');
});

