<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\MypageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\AccountController;

Route::get('/', [ProductController::class, 'index'])->name('product_index');
Route::get('/products', [ProductController::class, 'index'])->name('product_index');
Route::get('/contact', [ContactController::class, 'create'])->name('contact_form');
Route::post('/contact', [ContactController::class, 'store'])->name('contact_send');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/products/{product}/like', [LikeController::class, 'store'])->name('product_like');
    Route::delete('/products/{product}/like', [LikeController::class, 'destroy'])->name('product_unlike');

    Route::get('/products/{product}/purchase', [SaleController::class, 'create'])->whereNumber('product')->name('product_purchase');
    Route::post('/products/{product}/buy', [SaleController::class, 'store'])->name('product_buy');

    Route::get('/mypage', [MypageController::class, 'index'])->name('mypage');
    Route::get('/mypage/likes', [MypageController::class, 'likes'])->name('mypage_likes');
    Route::get('mypage/products/{product}', [ListingController::class, 'show'])->name('listing_show');

    Route::get('/products/new',       [ListingController::class, 'create'])->name('product_new');
    Route::post('/products',          [ListingController::class, 'store'])->name('product_store');
    Route::get('/products/{product}/edit', [ListingController::class, 'edit'])->name('product_edit');
    Route::put('/products/{product}', [ListingController::class, 'update'])->name('product_update');
    Route::delete('/products/{product}', [ListingController::class, 'destroy'])->name('product_delete');

    Route::get('/account/edit', [AccountController::class, 'edit'])->name('account_edit');
    Route::put('/account',      [AccountController::class, 'update'])->name('account_update');
    Route::delete('/account',   [AccountController::class, 'destroy'])->name('account_destroy');
});

Route::get('/products/{product}', [ProductController::class, 'show'])
    ->whereNumber('product')
    ->name('product_show');

require __DIR__.'/auth.php';
