<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])
    ->prefix('dashboard')
    ->name('dashboard.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('index');

        Route::middleware('admin')->group(function () {
            Route::resource('product', ProductController::class)->except('show');
            Route::resource('product.gallery', GalleryController::class)->shallow()->only([
                'index', 'create', 'store', 'destroy',
            ]);
            Route::resource('category', CategoryController::class)->except('show');
            Route::resource('subscription', SubscriptionController::class)->only([
                'index', 'show', 'edit', 'update',
            ]);
        });
    });
