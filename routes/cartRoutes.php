<?php

use App\Http\Controllers\CartController;

Route::prefix('v1/cart')->middleware(['auth:sanctum'])->group(function () {
    Route::get('/', [CartController::class, 'index'])->middleware([
        'isAdmin'
    ]);

    Route::get('/mycart', [CartController::class, 'show']);

    Route::post('/', [CartController::class, 'store']);

    Route::put('/{id}', [CartController::class, 'update']);

    Route::delete('/product/{id}', [CartController::class, 'destroy']);
    
    Route::delete('/', [CartController::class, 'clearAllCart']);
});
