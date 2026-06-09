<?php

use App\Http\Controllers\admin\AdminAuthenticationController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1/admin/auth')->group(function () {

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
})->middleware('throttle:20,1');
