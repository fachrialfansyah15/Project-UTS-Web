<?php

use Illuminate\Support\Facades\Route; 
use App\Http\Controller\BooksController; 
use App\Http\Controller\CategoryController; 
use App\Http\Controller\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dahsboard', [DashboardController::class, 'index'])->name('dashboard');

Route::prefix('Books')->group(function () {
    Route::get('/', [BooksController::class, 'index'])->name('student.index');
    Route::get('/create', [BooksController::class, 'create'])->name('student.create');
    Route::get('/{id}', [BooksController::class, 'show'])->name('student.show');
    Route::get('/{id}/edit', [BooksController::class, 'edit'])->name('student.edit');
    Route::get('/{id}/delete', [BooksController::class, 'delete'])->name('student.delete');

});
