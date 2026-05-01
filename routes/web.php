<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class)->name('home');
Route::get('/catalog', [ProductController::class, 'catalog'])->name('products.catalog');

Route::prefix('orders')->name('orders.')->group(function () {
    Route::get('/', [OrderController::class, 'index'])->name('index');
    Route::get('/create', [OrderController::class, 'create'])->name('create');
    Route::post('/', [OrderController::class, 'store'])->name('store');
    Route::get('/{order}', [OrderController::class, 'show'])->name('show');
    Route::post('/{order}/process', [OrderController::class, 'process'])->name('process');
    Route::post('/{order}/ship', [OrderController::class, 'ship'])->name('ship');
    Route::post('/{order}/deliver', [OrderController::class, 'deliver'])->name('deliver');
});

Route::get('/inventory', [ProductController::class, 'index'])->name('products.index');
Route::post('/inventory/{product}/restock', [ProductController::class, 'restock'])->name('products.restock');
