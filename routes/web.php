<?php

use Illuminate\Support\Facades\Route;
use OneDigi\Affiliate\Http\Controllers\OrderController;
use OneDigi\Affiliate\Http\Controllers\ProfileController;

Route::middleware(config('affiliate.middleware', ['web', 'auth']))
    ->prefix(config('affiliate.route_prefix', 'affiliate-management'))
    ->as(config('affiliate.route_name_prefix', 'affiliate-management.'))
    ->group(function (): void {
        Route::get('/', [ProfileController::class, 'show'])->name('index');
        Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
        Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    });
