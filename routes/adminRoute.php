<?php

use App\Http\Controllers\admin\AdminAuthenticationController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1/admin')->group(function () {

    Route::prefix("/auth")->group(function () {
        Route::post('/login', [AdminAuthenticationController::class, 'Login']);

        Route::post('/forgot-password', [AdminAuthenticationController::class, 'ForgetPassword']);

        Route::post('/reset-forget-password', [AdminAuthenticationController::class, 'ResetForgetPassword'])
            ->name('password.reset');

        Route::middleware(['auth:sanctum', 'isAdmin'])->group(function () {

            Route::get('/logout', [AdminAuthenticationController::class, 'Logout']);

            Route::get('/user', [AdminAuthenticationController::class, 'User']);

            Route::get('/email/verify/{id}/{hash}', [AdminAuthenticationController::class, 'verifyEmailConfirm'])
                ->middleware(['signed'])
                ->name('api.verification.verify');

            Route::get('/refresh', [AdminAuthenticationController::class, 'Refresh']);

        });
    });

    Route::get("/resoreProduct/{id}", [ProductController::class, 'restore'])
        ->middleware(['auth:sanctum', 'isAdmin']);

})->middleware('throttle:20,1');
