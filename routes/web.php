<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShihabProductController;
use App\Http\Controllers\MehediAuthController;

Route::get('/', [ShihabProductController::class, 'index'])->name('home');
Route::get('/product/{id}', [ShihabProductController::class, 'show'])->name('product.show');
Route::get('/search', [ShihabProductController::class, 'search'])->name('product.search');
Route::get('/brand/{brand_name}', [ShihabProductController::class, 'brandFilter'])->name('product.brand');
Route::post('/cart/add', [ShihabProductController::class, 'addToCart'])->name('cart.add');

Route::get('/login', [MehediAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [MehediAuthController::class, 'login']);
Route::get('/register', [MehediAuthController::class, 'showRegister'])->name('register');
Route::post('/register', [MehediAuthController::class, 'register']);
Route::post('/logout', [MehediAuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/cart', [\App\Http\Controllers\ShihabCartController::class, 'index'])->name('cart');
    Route::get('/orders', [\App\Http\Controllers\ShihabOrderController::class, 'index'])->name('order.history');
    Route::get('/profile/update', [MehediAuthController::class, 'editProfile'])->name('profile.update');
    Route::post('/profile/update', [MehediAuthController::class, 'updateProfile']);
    
    // Admin Routes
    Route::get('/admin/orders', [\App\Http\Controllers\ShihabOrderController::class, 'fullOrder'])->name('order.admin');
    Route::get('/admin/product/add', [\App\Http\Controllers\ShihabAdminProductController::class, 'addProductView'])->name('product.add');
    Route::get('/admin/product/update', [\App\Http\Controllers\ShihabAdminProductController::class, 'updateProductView'])->name('product.update');
});

Route::view('/about', 'mehedi_about')->name('about');
Route::view('/support', 'shihab_support')->name('support');

