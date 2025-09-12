<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Blog\PostController as BlogPostController;
use App\Http\Controllers\Blog\CategoryController as BlogCategoryController;
use App\Http\Controllers\Shop\ProductController as ShopProductController;
use App\Http\Controllers\Shop\CategoryController as ShopCategoryController;
use App\Http\Controllers\Shop\CartController;
use App\Http\Controllers\Shop\CheckoutController;
use Illuminate\Support\Facades\Route;

// Главная страница
Route::get('/', [HomeController::class, 'index'])->name('home');

// Блог
Route::prefix('blog')->name('blog.')->group(function () {
    Route::get('/', [BlogPostController::class, 'index'])->name('index');
    Route::get('/{post:slug}', [BlogPostController::class, 'show'])->name('show');
    Route::get('/category/{category:slug}', [BlogCategoryController::class, 'show'])->name('category');
});

// Магазин
Route::prefix('shop')->name('shop.')->group(function () {
    Route::get('/', [ShopProductController::class, 'index'])->name('index');
    Route::get('/product/{product:slug}', [ShopProductController::class, 'show'])->name('product');
    Route::get('/category/{category:slug}', [ShopCategoryController::class, 'show'])->name('category');
    
    // Корзина
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/remove/{item}', [CartController::class, 'remove'])->name('cart.remove');
    
    // Оформление заказа
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
});