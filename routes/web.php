<?php

use App\Http\Controllers\PosController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PosController::class, 'index'])->name('pos.index');
Route::post('/orders', [PosController::class, 'storeOrder'])->name('orders.store');
Route::post('/orders/import-csv', [PosController::class, 'importCsv'])->name('orders.import');
Route::patch('/orders/{order}/fulfillment', [PosController::class, 'updateFulfillment'])->name('orders.fulfillment');
Route::patch('/orders/{order}/cancel', [PosController::class, 'toggleCancel'])->name('orders.cancel');
Route::post('/products', [PosController::class, 'storeProduct'])->name('products.store');
Route::post('/dealers', [PosController::class, 'storeDealer'])->name('dealers.store');
Route::get('/export-csv', [PosController::class, 'exportCsv'])->name('orders.csv');
Route::get('/export-brand-items-csv', [PosController::class, 'exportBrandItemsCsv'])->name('orders.brand.csv');