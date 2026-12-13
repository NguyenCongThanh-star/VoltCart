<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ChatController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Shop\ChatController as ChatMessagesController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Administrator routes
|--------------------------------------------------------------------------
| Controllers: app/Http/Controllers/Admin
| Views:       resources/views/admin
|
| Every route in this group:
|   - starts with /admin            (prefix)
|   - is named admin.something      (name)
|   - requires a logged-in administrator ("auth" + "admin" middleware, rule R-24)
|
| Planned URLs:
|   GET /admin                 dashboard                       (Q-02)
|   /admin/categories          category management             (Q-03)
|   /admin/products            product management              (Q-04, Q-05, Q-06)
|   /admin/orders              orders and status updates       (Q-07, Q-08)
|   /admin/customers           customers, lock / unlock        (Q-09)
|   /admin/coupons             coupon management               (Q-10)
|   /admin/reports/revenue     revenue report                  (Q-11)
|   /admin/reports/low-stock   products running low            (M-03)
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        // Where LoginController sends an administrator (Q-02).
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('reports/revenue', [ReportController::class, 'revenue'])->name('reports.revenue');
        Route::get('reports/low-stock', [ReportController::class, 'lowStock'])->name('reports.low-stock');

        Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
        Route::prefix('chat/{conversation}')->whereNumber('conversation')->name('chat.')
            ->controller(ChatMessagesController::class)->group(function () {
                Route::get('/messages', 'messages')->name('messages');
                Route::post('/messages', 'store')->middleware('throttle:20,1')->name('store'); // review of PR #9 (C1)
                Route::patch('/read', 'markAsRead')->name('read');
            });

        Route::resource('categories', CategoryController::class)->except('show');
        Route::resource('products', ProductController::class)->except('show');

        Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');

        Route::get('customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('customers/{user}', [CustomerController::class, 'show'])->name('customers.show');
        Route::patch('customers/{user}/status', [CustomerController::class, 'toggleStatus'])->name('customers.status');

        Route::resource('coupons', CouponController::class)->except(['show', 'destroy']);
        Route::patch('coupons/{coupon}/toggle', [CouponController::class, 'toggle'])->name('coupons.toggle');
    });
