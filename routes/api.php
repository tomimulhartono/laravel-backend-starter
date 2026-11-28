<?php

use App\Http\Controllers\API\CategoryController;
use App\Http\Controllers\API\MidtransController;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\SubscriptionController;
use App\Http\Controllers\API\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:api')->group(function () {
    Route::get('products', [ProductController::class, 'all']);
    Route::get('categories', [CategoryController::class, 'all']);

    Route::middleware('throttle:api-auth')->group(function () {
        Route::post('login', [UserController::class, 'login']);
        Route::post('register', [UserController::class, 'register']);
    });

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('user', [UserController::class, 'fetch']);
        Route::post('user', [UserController::class, 'updateProfile']);
        Route::post('logout', [UserController::class, 'logout']);
        Route::post('checkout', [SubscriptionController::class, 'checkout']);
    });

    Route::post('midtrans/callback', [MidtransController::class, 'callback']);
});
