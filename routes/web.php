<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StockMovementController;

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Authenticated Area
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    /**
     * Dashboard
     */
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /**
     * Profile
     */
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    /**
     * Produk (CRUD)
     */
    Route::resource('products', ProductController::class);
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])
        ->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])
        ->name('products.update');


    // Export Products to PDF
    Route::get('/products/export/pdf', [ProductController::class, 'exportPdf'])
    ->name('products.export.pdf');


    // Check Name Uniqueness via AJAX
    Route::post('/products/check-name', [ProductController::class, 'checkName'])
        ->name('products.check-name');

    /**
     * Stok Masuk & Keluar
     */
    Route::get('/products/{product}/stock', [StockMovementController::class, 'create'])
        ->name('stock.create');

    Route::post('/products/{product}/stock', [StockMovementController::class, 'store'])
        ->name('stock.store');

});

/*
|--------------------------------------------------------------------------
| Auth routes (login, register, dll)
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';
