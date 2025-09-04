<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::view('/products', 'products.products');
Route::view('/product', 'products.product');

Route::controller(ProductController::class)->group(function() {
    Route::get('/','getLastThreeProducts')
        ->name('home');
    Route::get('/products', 'products');
    Route::get('/product/{id}', 'product');
    Route::get('/categories/{categoryName}', 'showCategory')
        ->name('products.category');
    // Route::get('/categories', 'showAllCategories')
    //     ->name('products.all-categories');
    Route::get('/brands/{brandName}', 'showBrand');
});

Route::controller(CartController::class)->group(function() {
    Route::post('/panier/store', 'store')
        ->name('cart.store');
    Route::post('/panier/destroy', 'destroy')
        ->name('cart.destroy');
    Route::get('/panier', 'index')
        ->name('cart.index');
});

Route::controller(AuthController::class)->group(function() {
    Route::get('/login', function() {
        return view('auth.login');
    })->name('login');
    Route::post('/login', 'login')
        ->name('auth.login');
    Route::get('/register', function() {
        return view('auth.register');
    })->name('register');
    Route::post('/register', 'store')
        ->name('auth.store');

});

Route::controller(CheckoutController::class)->group(function() {
    Route::get('/checkout', 'index')
        ->name('checkout')
        ->middleware('auth');

    Route::post('/checkout/store', 'store')
        ->name('checkout.store');
});

Route::get('/contact/email', [ContactController::class, 'sendEmail'])->name('contact.email');
