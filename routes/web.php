<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\TurnoverController;
use App\Http\Controllers\CatalogController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {

    Route::post('/items/{item}/restock', [ItemController::class, 'restock'])->name('items.restock');

    Route::post('/items/{item}/sell', [ItemController::class, 'sell'])->name('items.sell');

    Route::resource('items', ItemController::class);

    Route::get('/turnover', [TurnoverController::class, 'index'])->name('turnover.index');
});

Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');

require __DIR__ . '/auth.php';