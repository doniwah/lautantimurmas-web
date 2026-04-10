<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;

// API routes for AJAX calls
Route::middleware('auth:sanctum')->group(function () {
    // Satuans
    Route::get('/satuans', [SatuanController::class, 'index']);
    Route::post('/satuans', [SatuanController::class, 'store']);

    // Low stock products
    Route::get('/products/low-stock', [ProductController::class, 'lowStock']);

    // Reports (JSON)
    Route::get('/reports/stock-in', [ReportController::class, 'stockIn']);
    Route::get('/reports/stock-out', [ReportController::class, 'stockOut']);
    Route::get('/reports/stock', [ReportController::class, 'stock']);
    Route::get('/reports/asset', [ReportController::class, 'asset']);
    Route::get('/reports/margin', [ReportController::class, 'margin']);
});
