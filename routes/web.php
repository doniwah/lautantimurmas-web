<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\BundleController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ActivityLogController;

// ── Public Routes ──────────────────────────────────────────────
Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ── Authenticated Routes ───────────────────────────────────────
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('role:admin,owner')
        ->name('dashboard');

    // Products
    Route::get('/products', [ProductController::class, 'index'])
        ->middleware('permission:products')
        ->name('products.index');
    Route::post('/products', [ProductController::class, 'store'])
        ->middleware('permission:products')
        ->name('products.store');
    Route::put('/products/{product}', [ProductController::class, 'update'])
        ->middleware('permission:products')
        ->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])
        ->middleware('permission:products')
        ->name('products.destroy');
    Route::post('/products/upload-image', [ProductController::class, 'uploadImage'])
        ->middleware('permission:products')
        ->name('products.upload-image');

    // Bundles
    Route::get('/bundles', [BundleController::class, 'index'])
        ->middleware('permission:bundles')
        ->name('bundles.index');
    Route::post('/bundles', [BundleController::class, 'store'])
        ->middleware('permission:bundles')
        ->name('bundles.store');
    Route::put('/bundles/{bundle}', [BundleController::class, 'update'])
        ->middleware('permission:bundles')
        ->name('bundles.update');
    Route::delete('/bundles/{bundle}', [BundleController::class, 'destroy'])
        ->middleware('permission:bundles')
        ->name('bundles.destroy');

    // Stock In
    Route::get('/stock-in', [StockInController::class, 'index'])
        ->middleware('permission:stock_in')
        ->name('stock-in.index');
    Route::post('/stock-in', [StockInController::class, 'store'])
        ->middleware('permission:stock_in')
        ->name('stock-in.store');

    // Stock Out
    Route::get('/stock-out', [StockOutController::class, 'index'])
        ->middleware('permission:stock_out')
        ->name('stock-out.index');
    Route::post('/stock-out', [StockOutController::class, 'store'])
        ->middleware('permission:stock_out')
        ->name('stock-out.store');

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])
        ->middleware('permission:reports')
        ->name('reports.index');

    // History
    Route::get('/history', [ActivityLogController::class, 'index'])
        ->middleware('permission:history')
        ->name('history.index');

    // Suppliers
    Route::get('/suppliers', [SupplierController::class, 'index'])
        ->middleware('permission:suppliers')
        ->name('suppliers.index');
    Route::post('/suppliers', [SupplierController::class, 'store'])
        ->middleware('permission:suppliers')
        ->name('suppliers.store');
    Route::put('/suppliers/{supplier}', [SupplierController::class, 'update'])
        ->middleware('permission:suppliers')
        ->name('suppliers.update');
    Route::delete('/suppliers/{supplier}', [SupplierController::class, 'destroy'])
        ->middleware('permission:suppliers')
        ->name('suppliers.destroy');

    // Users (Owner only)
    Route::get('/users', [UserController::class, 'index'])
        ->middleware('role:owner')
        ->name('users.index');
    Route::post('/users', [UserController::class, 'store'])
        ->middleware('role:owner')
        ->name('users.store');
    Route::put('/users/{user}', [UserController::class, 'update'])
        ->middleware('role:owner')
        ->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])
        ->middleware('role:owner')
        ->name('users.destroy');

    // Admin Permissions (Owner only)
    Route::get('/admin-permissions', [UserController::class, 'adminPermissions'])
        ->middleware('role:owner')
        ->name('admin-permissions');
    Route::put('/users/{user}/permissions', [UserController::class, 'updatePermissions'])
        ->middleware('role:owner')
        ->name('users.update-permissions');

    // Settings
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::get('/settings/backup', [SettingController::class, 'backup'])->name('settings.backup');
});
