<?php

use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TodoController::class, 'index'])->name('index');

Route::get('/add', [TodoController::class, 'view'])->name('view');

Route::post('/add', [TodoController::class, 'add'])->name('add.todo');

Route::delete('/delete/{id}', [TodoController::class, 'delete'])->name('delete.todo');

Route::get('/edit/{id}', [TodoController::class, 'edit'])->name('edit.todo');

Route::put('/update/{id}', [TodoController::class, 'update'])->name('update');
