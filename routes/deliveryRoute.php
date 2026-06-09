<?php

use App\Http\Controllers\delivery\DeliveryAuthenticationController;

Route::prefix('v1/delivery/auth')->group(function () {

    Route::post('/register', [DeliveryAuthenticationController::class, 'Register']);

    Route::post('/login', [DeliveryAuthenticationController::class, 'Login']);

    Route::post('/forgot-password', [DeliveryAuthenticationController::class, 'ForgetPassword']);

    Route::post('/reset-forget-password', [DeliveryAuthenticationController::class, 'ResetForgetPassword'])
        ->name('password.reset');

    Route::middleware(['auth:sanctum', 'isDelivery'])->group(function () {

        Route::get('/logout', [DeliveryAuthenticationController::class, 'Logout']);

        Route::get('/user', [DeliveryAuthenticationController::class, 'User']);

        Route::get('/email/verify/{id}/{hash}', [DeliveryAuthenticationController::class, 'verifyEmailConfirm'])
            ->middleware(['signed'])
            ->name('api.verification.verify');

        Route::get('/refresh', [DeliveryAuthenticationController::class, 'Refresh']);

    });
});
