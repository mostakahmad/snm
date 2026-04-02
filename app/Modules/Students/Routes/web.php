<?php

use App\Modules\Students\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->prefix('students')->name('students.')->group(function (): void {
    Route::get('/', [StudentController::class, 'index'])->middleware('permission:students.student.view')->name('index');
    Route::get('/create', [StudentController::class, 'create'])->middleware('permission:students.student.create')->name('create');
    Route::post('/', [StudentController::class, 'store'])->middleware('permission:students.student.create')->name('store');
    Route::get('/{student}', [StudentController::class, 'show'])->middleware('permission:students.student.view')->name('show');
    Route::get('/{student}/edit', [StudentController::class, 'edit'])->middleware('permission:students.student.update')->name('edit');
    Route::put('/{student}', [StudentController::class, 'update'])->middleware('permission:students.student.update')->name('update');
    Route::post('/{student}/activate', [StudentController::class, 'activate'])->middleware('permission:students.student.activate')->name('activate');
    Route::post('/{student}/deactivate', [StudentController::class, 'deactivate'])->middleware('permission:students.student.activate')->name('deactivate');
});

