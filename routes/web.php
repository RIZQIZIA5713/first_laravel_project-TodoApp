<?php

use App\Http\Controllers\api\TodoCategoriesController;
use App\Http\Controllers\api\TodoController;
use Illuminate\Support\Facades\Route;

Route::middleware(['userLogin'])->group(function () {
    
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return redirect('home');
    })->name('dashboard');

    Route::get('/', function () {
        return view('home');
    })->name('home');

    Route::get('/todos/{id}', function ($id) {
        return view('todos', ['category_id' => $id]);
    })->name('todos');

});

Route::middleware([
    'auth:sanctum',
    ])->group(function () {
        Route::group(['alias' => 'api.', 'prefix'=> '/backend'], function () {
            Route::resources([
                'todos' => TodoController::class,
                'todo-categories' => TodoCategoriesController::class,
            ]);
            
            Route::get('/todo-categories/search', [TodoCategoriesController::class, 'search']);

            Route::post('/todos/{id}/check', [TodoController::class, 'check']);
    });
});