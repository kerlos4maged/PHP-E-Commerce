<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1/products')->group(function () {
    Route::get('/', [ProductController::class, 'index']);

    Route::get('/{id}', [ProductController::class, 'show'])
        ->middleware(['auth:sanctum', 'checkPermission:view products']);

    Route::post('/', [ProductController::class, 'store'])
        ->middleware(['auth:sanctum', 'checkPermission:create products']);

    Route::put('/{id}', [ProductController::class, 'update'])
        ->middleware(['auth:sanctum', 'checkPermission:edit products']);

    Route::delete('/{id}', [ProductController::class, 'destroy'])
        ->middleware(['auth:sanctum', 'checkPermission:delete products']);
});
