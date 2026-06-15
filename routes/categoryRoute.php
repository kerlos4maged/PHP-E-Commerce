<?php

use App\Http\Controllers\CategoryController;

Route::prefix('v1/category')->group(function () {
    Route::get('/', [CategoryController::class, 'index']);

    Route::get('/{id}', [CategoryController::class, 'show'])
        ->middleware(['auth:sanctum']);

        Route::post('/', [CategoryController::class, 'store'])
        ->middleware('isAdmin');

    Route::put('/{id}', [CategoryController::class, 'update'])
        ->middleware('isAdmin');

    Route::delete('/{id}', [CategoryController::class, 'destroy'])
        ->middleware('isAdmin');
});
