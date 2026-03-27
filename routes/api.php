<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\DanimProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application.
| These routes are loaded by the framework and are all assigned to
| the "api" middleware group.
|
*/
// Route::get('/products', [ProductController::class, 'index']);
// Route::get('/products/{product}', [ProductController::class, 'show']);

// Route::get('/danim-products', [DanimProductController::class, 'index']);
// Route::get('/danim-products/{product}', [DanimProductController::class, 'show']);

Route::apiResource('products', ProductController::class);
Route::apiResource('danim-products', DanimProductController::class);

