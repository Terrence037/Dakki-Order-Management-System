<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PosController;
use App\Http\Middleware\DakkiAuthMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware([DakkiAuthMiddleware::class])->group(function () {
    Route::get('/', [PosController::class, 'index'])->name('pos.index');
    Route::post('/orders', [PosController::class, 'storeOrder'])->name('orders.store');
    Route::patch('/orders/{order}/fulfillment', [PosController::class, 'updateFulfillment'])->name('orders.fulfillment');
    Route::patch('/orders/{order}/cancel', [PosController::class, 'toggleCancel'])->name('orders.cancel');
    Route::post('/products', [PosController::class, 'storeProduct'])->name('products.store');
    Route::post('/dealers', [PosController::class, 'storeDealer'])->name('dealers.store');
    Route::get('/export-csv', [PosController::class, 'exportCsv'])->name('orders.csv');
    Route::get('/export-filtered-csv', [PosController::class, 'exportFilteredCsv'])->name('orders.exportFiltered');
    Route::post('/import-csv', [PosController::class, 'importCsv'])->name('orders.import');
    Route::post('/import-dealers-csv', [PosController::class, 'importDealersCsv'])->name('dealers.import');
    Route::get('/sample-import-csv', [PosController::class, 'downloadSampleCsv'])->name('orders.sampleCsv');
});