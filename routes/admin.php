<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ColorController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Middleware\SetAdminSessionCookie;

Route::prefix('admin')->middleware(SetAdminSessionCookie::class)->group(function () {
    // /admin -> dashboard when logged in as admin, otherwise the admin login page
    Route::get('/', function () {
        return auth('admin')->check()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('admin.login');
    })->name('admin.home');

    // Auth Routes (No middleware)
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
        Route::post('/login', [AuthController::class, 'login'])->name('admin.login.post');
    });

    // Protected Routes
    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

        // Category Routes
        Route::resource('categories', CategoryController::class)->names('admin.categories');

        // Color Routes
        Route::resource('colors', ColorController::class)->names('admin.colors')->except(['show']);

        // Product Routes
        Route::resource('products', ProductController::class)->names('admin.products');

        // Order Routes
        Route::get('/orders/fetch-customers', [OrderController::class, 'fetchCustomers'])->name('admin.orders.fetch-customers');
        Route::get('/orders/{order}/invoice', [OrderController::class, 'invoice'])->name('admin.orders.invoice');
        Route::resource('orders', OrderController::class)->names('admin.orders')->only(['index', 'show', 'edit', 'update', 'destroy']);

        // User Routes
        Route::resource('users', UserController::class)->names('admin.users')->only(['index', 'show', 'edit', 'update']);
    });
});
