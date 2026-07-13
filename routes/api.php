<?php

use App\Http\Controllers\CityController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Product Routes
Route::apiResource('products', ProductController::class);

// City Routes
Route::apiResource('cities', CityController::class)->only(['index', 'store']);

// Order Routes
Route::apiResource('orders', OrderController::class)->only(['index']);
