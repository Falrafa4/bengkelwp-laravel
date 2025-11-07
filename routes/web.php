<?php

use App\Models\Negotiation;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderItemController;
use App\Http\Controllers\NegotiationController;

// routing landing page
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/services', [PageController::class, 'services'])->name('pages.services');
Route::get('/gallery', [PageController::class, 'gallery'])->name('pages.gallery');
Route::get('/contact', [PageController::class, 'contact'])->name('pages.contact');
Route::get('/about', [PageController::class, 'about'])->name('pages.about');

// routing authentication
Route::get('/login', [PageController::class,'login'])->name('auth.login');
Route::get('/register', [PageController::class,'register'])->name('auth.register');

// dashboard/admin/...
Route::prefix('dashboard/admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.home');

    // admin.services
    Route::prefix('/services')->group(function() {
        Route::get('/', [ServiceController::class, 'index'])->name('admin.services');
        Route::get('/manage', [ServiceController::class, 'create'])->name('admin.services.create');
    });

    // admin.customers
    Route::prefix('/customers')->controller(CustomerController::class)->group(function() {
        Route::get('/', 'index')->name('admin.customers');
        Route::get('/kelola', 'create')->name('admin.customers.create');

        Route::post('/kelola', 'store')->name('admin.customers.store');
        Route::get('kelola/{id}', 'edit')->name('admin.customers.edit');
        Route::put('kelola/{id}', 'update')->name('admin.customers.update');
        Route::delete('kelola/{id}', 'destroy')->name('admin.customers.destroy');
    });

    // admin.orders
    Route::prefix('/orders')->controller(OrderController::class)->group(function() {
        Route::get('/', 'index')->name('admin.orders');
    });

    // admin.ordersItem
    Route::prefix('/orders-item')->controller(OrderItemController::class)->group(function() {
        Route::get('/', 'index')->name('admin.ordersItem');
    });

    // admin.offers
    Route::prefix('/offers')->controller(OfferController::class)->group(function() {
        Route::get('/', 'index')->name('admin.offers');
    });

    // admin.negotiations
    Route::prefix('/negotiations')->controller(NegotiationController::class)->group(function() {
        Route::get('/', 'index')->name('admin.nego');
    });

    // admin.payments
    Route::prefix('/payments')->controller(PaymentController::class)->group(function() {
        Route::get('/', 'index')->name('admin.payments');
    });
});