<?php

use App\Modules\Employees\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('employees')->name('employees.')->group(function (): void {
    Route::get('/', [EmployeeController::class, 'index'])->middleware('permission:employees.employee.view')->name('index');
    Route::get('/create', [EmployeeController::class, 'create'])->middleware('permission:employees.employee.create')->name('create');
    Route::post('/', [EmployeeController::class, 'store'])->middleware('permission:employees.employee.create')->name('store');
    Route::get('/{employee}', [EmployeeController::class, 'show'])->middleware('permission:employees.employee.view')->name('show');
    Route::get('/{employee}/edit', [EmployeeController::class, 'edit'])->middleware('permission:employees.employee.update')->name('edit');
    Route::put('/{employee}', [EmployeeController::class, 'update'])->middleware('permission:employees.employee.update')->name('update');
});

