<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\IngredientController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InventoryMovementController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('categories', CategoryController::class);
Route::resource('ingredients', IngredientController::class);
Route::resource('inventory-movements', InventoryMovementController::class)->only(['index', 'create', 'store', 'show',]);
