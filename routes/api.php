<?php

use Illuminate\Support\Facades\Route;

Route::prefix('v1/products')->group(function () {
    Route::get('all', function () {
        return response()->json([
            'this is response for testing'
        ]);
    })->middleware(['auth:sanctum', 'checkPermission:view products']);
});

include_once __DIR__ . '/customerRoute.php';
include_once __DIR__ . '/adminRoute.php';
include_once __DIR__ . '/deliveryRoute.php';
