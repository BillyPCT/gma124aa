<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::get('/produk', fn () => view('produk', ['products' => Product::latest()->get()]))->name('produk');
Route::view('/news', 'news')->name('news');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard.beranda')->name('dashboard');
    Route::view('/dashboard/profile', 'dashboard.profile')->name('dashboard.profile');

    Route::resource('dashboard/produk', ProductController::class)
        ->parameters(['produk' => 'product'])
        ->names('dashboard.produk')
        ->except('show');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});