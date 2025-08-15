<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MenuController;
use App\Http\Controllers\Api\OrderController;




// Default route untuk user (butuh auth)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Auth routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // CRUD Post tanpa create & edit (karena API)
    Route::resource('/menus', App\Http\Controllers\Api\MenuController::class)->except(['create', 'edit']);
    Route::resource('orders', App\Http\Controllers\Api\OrderController::class)->except(['create', 'edit']);
    Route::resource('orders_items', App\Http\Controllers\Api\OrderItemController::class)->except(['create', 'edit']);
});
