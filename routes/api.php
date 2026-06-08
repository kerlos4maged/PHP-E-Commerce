<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\CustomerAuthenticationController;

Route::prefix('v1/customer/auth')->group(function () {

    Route::post('/register', [CustomerAuthenticationController::class, 'Register']);

    Route::post('/login', [CustomerAuthenticationController::class, 'Login']);

    Route::post('/forgot-password', [CustomerAuthenticationController::class, 'ForgetPassword']);

    Route::post('/reset-forget-password', [CustomerAuthenticationController::class, 'ResetForgetPassword'])
        ->name('password.reset');

    Route::middleware(['auth:sanctum', 'isCustomer'])->group(function () {

        Route::get('/logout', [CustomerAuthenticationController::class, 'Logout']);

        Route::get('/user', [CustomerAuthenticationController::class, 'User']);

        Route::get('/email/verify/{id}/{hash}', [CustomerAuthenticationController::class, 'verifyEmailConfirm'])
            ->middleware(['signed'])
            ->name('api.verification.verify');

        Route::get('/refresh', [CustomerAuthenticationController::class, 'Refresh']);

    });
});

include_once __DIR__.'/adminRoute.php';
include_once __DIR__.'/deliveryRoute.php';
