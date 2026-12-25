<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\TurnoverController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Models\OrderItem;

Route::get('/', [CatalogController::class, 'index'])->name('catalog.index');

Route::middleware('auth')->group(function () {

    Route::post('/items/{item}/restock', [ItemController::class, 'restock'])->name('items.restock');

    Route::post('/items/{item}/sell', [ItemController::class, 'sell'])->name('items.sell');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');

    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

    Route::post('/orders/{order}/confirm', [OrderController::class, 'confirm'])->name('orders.confirm');

    Route::resource('items', ItemController::class);

    Route::get('/turnover', [TurnoverController::class, 'index'])->name('turnover.index');

    Route::patch('/orders/{order}/items/{item}', [OrderController::class, 'updateItem'])->name('orders.items.update');
});

//Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{item}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update/{item}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{item}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/thank-you/{order}', [CheckoutController::class, 'thankYou'])->name('checkout.thank-you');

require __DIR__ . '/auth.php';