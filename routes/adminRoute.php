<?php

use App\Http\Controllers\Auth\DeliveryAuthenticationController;

Route::prefix('v1/Admin/auth')->group(function () {

    Route::post('/login', [DeliveryAuthenticationController::class, 'Login']);

    Route::post('/forgot-password', [DeliveryAuthenticationController::class, 'ForgetPassword']);

    Route::post('/reset-forget-password', [DeliveryAuthenticationController::class, 'ResetForgetPassword'])
        ->name('password.reset');

    Route::middleware(['auth:sanctum', 'isAdmin'])->group(function () {

        Route::get('/logout', [DeliveryAuthenticationController::class, 'Logout']);

        Route::get('/user', [DeliveryAuthenticationController::class, 'User']);

        Route::get('/email/verify/{id}/{hash}', [DeliveryAuthenticationController::class, 'verifyEmailConfirm'])
            ->middleware(['signed'])
            ->name('api.verification.verify');

        Route::get('/refresh', [DeliveryAuthenticationController::class, 'Refresh']);

    });
})->middleware('throttle:20,1');
