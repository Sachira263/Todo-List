<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;

Route::get('/', function () {
    return redirect('/todos');
});

// Show all todos
Route::get('/todos', [TodoController::class, 'index'])->name('todos.index');

// Show create form
Route::get('/todos/create', [TodoController::class, 'create'])->name('todos.create');

// Store new todo
Route::post('/todos', [TodoController::class, 'store'])->name('todos.store');

// Show edit form
Route::get('/todos/{id}/edit', [TodoController::class, 'edit'])->name('todos.edit');

// Update todo
Route::put('/todos/{id}', [TodoController::class, 'update'])->name('todos.update');

// Delete todo
Route::delete('/todos/{id}', [TodoController::class, 'destroy'])->name('todos.destroy');

