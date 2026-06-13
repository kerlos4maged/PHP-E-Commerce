<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1/products')->group(function () {
    Route::get('all', [ProductController::class, 'index'])
        ->middleware(['auth:sanctum', 'checkPermission:view products']);

    Route::get('product/{id}', [ProductController::class, 'show'])
        ->middleware(['auth:sanctum', 'checkPermission:view products']);

    Route::post('create', [ProductController::class, 'store'])
        ->middleware(['auth:sanctum', 'checkPermission:create products']);

    Route::put('update/{id}', [ProductController::class, 'update'])
        ->middleware(['auth:sanctum', 'checkPermission:edit products']);

    Route::delete('delete/{product}', [ProductController::class, 'destroy'])
        ->middleware(['auth:sanctum', 'checkPermission:delete products']);

});
