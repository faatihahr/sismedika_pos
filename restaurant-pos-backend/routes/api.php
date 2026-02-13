<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TableController;
use App\Http\Controllers\Api\FoodController;
use App\Http\Controllers\Api\OrderController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/login', [AuthController::class, 'login']);
Route::get('/tables', [TableController::class, 'index']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    
    Route::get('/tables/{table}', [TableController::class, 'show']);
    Route::put('/tables/{table}/status', [TableController::class, 'updateStatus']);
    
    Route::get('/foods', [FoodController::class, 'index']);
    Route::post('/foods', [FoodController::class, 'store']);
    Route::get('/foods/{food}', [FoodController::class, 'show']);
    Route::put('/foods/{food}', [FoodController::class, 'update']);
    Route::delete('/foods/{food}', [FoodController::class, 'destroy']);
    
    Route::get('/orders', [OrderController::class, 'index']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders/{order}', [OrderController::class, 'show']);
    Route::post('/orders/{order}/items', [OrderController::class, 'addItem']);
    Route::put('/orders/{order}/items/{orderItem}', [OrderController::class, 'updateItem']);
    Route::delete('/orders/{order}/items/{orderItem}', [OrderController::class, 'removeItem']);
    Route::post('/orders/{order}/close', [OrderController::class, 'close']);
    Route::post('/orders/{order}/payment', [OrderController::class, 'payment']);
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel']);
});
