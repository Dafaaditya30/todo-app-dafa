<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoListController;
use App\Http\Controllers\TaskController;

// Default route
Route::get('/', function () {
    return redirect()->route('todolists.index');
});

// CRUD TodoLists
Route::resource('todolists', TodoListController::class);

// CRUD Tasks (nested)
Route::resource('todolists.tasks', TaskController::class);

// Drag & Drop reorder (dalam 1 kolom)
Route::post('/todolists/{todolist}/tasks/reorder', 
    [TaskController::class, 'reorder']
)->name('tasks.reorder');

// Drag & Drop Kanban (pindah status antar kolom)
Route::post('/todolists/{todolist}/tasks/reorder-status', 
    [TaskController::class, 'reorderStatus']
)->name('tasks.reorder-status');

// Pindah task antar list
Route::post('/todolists/{todolist}/tasks/{task}/move',
    [TaskController::class, 'move']
)->name('todolists.tasks.move');
