<?php

use App\Http\Controllers\api\TodoCategoriesController;
use App\Http\Controllers\api\TodoController;
use App\Models\TodoCategory;
use App\Models\TodoList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

