<?php

use App\Http\Controllers\CheckoutController;

Route::prefix('v1/checkout')->middleware(['auth:sanctum'])->group(function () {

    Route::get('/', [CheckoutController::class, 'index'])
        ->middleware(['isAdmin', 'checkPermission:view orders']);

    Route::get('/myOrders', [CheckoutController::class, 'show']);

    Route::post('/', [CheckoutController::class, 'store']);

    Route::put('/{id}', [CheckoutController::class, 'update']);

    Route::delete('/{id}', [CheckoutController::class, 'destroy']);
});
