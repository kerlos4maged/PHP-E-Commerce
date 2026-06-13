<?php

use App\Http\Controllers\CategoryController;

Route::prefix('v1/category')->group(function () {
    Route::get('all', [CategoryController::class, 'index']);
    
    Route::get('category/{id}', [CategoryController::class, 'show'])
        ->middleware(['auth:sanctum']);

    Route::post('create', [CategoryController::class, 'store'])
        ->middleware(['auth:sanctum', 'isAdmin']);

    Route::put('update/{id}', [CategoryController::class, 'update'])
        ->middleware(['auth:sanctum', 'isAdmin']);

    Route::delete('delete/{product}', [CategoryController::class, 'destroy'])
        ->middleware(['auth:sanctum', 'isAdmin']);
});
