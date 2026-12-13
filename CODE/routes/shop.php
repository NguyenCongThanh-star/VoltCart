<?php

use App\Http\Controllers\Shop\CartController;
use App\Http\Controllers\Shop\ChatController;
use App\Http\Controllers\Shop\CheckoutController;
use App\Http\Controllers\Shop\HomeController;
use App\Http\Controllers\Shop\OrderLookupController;
use App\Http\Controllers\Shop\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Shop routes (guests and members)
|--------------------------------------------------------------------------
| Controllers: app/Http/Controllers/Shop
| Views:       resources/views/shop
|
| URLs:
|   GET    /                        home page                       (C-01)
|   GET    /products                list, search, filter, sort      (C-02, C-03, C-04)
|   GET    /products/{slug}         product detail                  (C-05)
|   GET    /cart                    cart page (JSON if asked)       (C-10)
|   POST   /cart/items              add to cart (AJAX)              (C-10, C-11)
|   PATCH  /cart/items/{productId}  change the quantity (AJAX)      (C-10, C-11)
|   DELETE /cart/items/{productId}  remove from cart (AJAX)         (C-10)
|   POST   /cart/coupon             apply a coupon (AJAX)           (C-13)
|   DELETE /cart/coupon             remove the coupon (AJAX)        (C-13)
|   GET    /checkout                checkout form                   (C-12, C-14)
|   POST   /checkout                place the order                 (C-15)
|   GET    /checkout/confirmation   order placed page               (C-16)
|   GET    /order-lookup            guest order lookup form         (M-01)
|   POST   /order-lookup            find the order (5 wrong a min.) (M-01)
|   GET    /order-lookup/result     the order found, shown once     (M-01)
|
| The JSON of the cart API is described in DOCUMENTATION/guides/CART_API.md.
| The order lookup pages are described in DOCUMENTATION/guides/ORDER_LOOKUP.md.
| The variables of the product pages are listed in DOCUMENTATION/guides/PRODUCT_PAGES.md.
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('auth')->prefix('chat')->name('chat.')->controller(ChatController::class)->group(function () {
    Route::get('/messages', 'messages')->name('messages');
    // Review of PR #9 (C1): at most 20 messages a minute.
    Route::post('/messages', 'store')->middleware('throttle:20,1')->name('store');
    Route::patch('/read', 'markAsRead')->name('read');
});

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');

Route::prefix('cart')->name('cart.')->controller(CartController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/items', 'store')->name('items.store');
    Route::patch('/items/{productId}', 'update')->whereNumber('productId')->name('items.update');
    Route::delete('/items/{productId}', 'destroy')->whereNumber('productId')->name('items.destroy');
    // Week 7 review: slows down guessing coupon codes.
    Route::post('/coupon', 'applyCoupon')->middleware('throttle:10,1')->name('coupon.store');
    Route::delete('/coupon', 'removeCoupon')->name('coupon.destroy');
});

Route::prefix('checkout')->name('checkout.')->controller(CheckoutController::class)->group(function () {
    Route::get('/', 'create')->name('create');
    Route::post('/', 'store')->name('store');
    Route::get('/confirmation', 'confirmation')->name('confirmation');
});

Route::prefix('order-lookup')->name('order-lookup.')->controller(OrderLookupController::class)->group(function () {
    Route::get('/', 'create')->name('create');
    Route::post('/', 'store')->name('store');
    Route::get('/result', 'show')->name('show');
});
