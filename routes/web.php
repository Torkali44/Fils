<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CoinController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Seller;

/* ---------- Public ---------- */
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('search', [HomeController::class, 'search'])->name('search');

Route::prefix('catalog')->name('catalog.')->withoutScopedBindings()->group(function () {
    Route::get('/', [CatalogController::class, 'sections'])->name('sections');
    Route::get('{category:slug}', [CatalogController::class, 'subsections'])->name('subsections');
    Route::get('{category:slug}/{sub:slug}', [CatalogController::class, 'countries'])->name('countries');
    Route::get('{category:slug}/{sub:slug}/{country:slug}', [CatalogController::class, 'denominations'])->name('denominations');
    Route::get('{category:slug}/{sub:slug}/{country:slug}/{denomination:slug}', [CatalogController::class, 'coins'])->name('coins');
});
Route::get('coin/{coin:slug}', [CoinController::class, 'show'])->name('coin.show');

/* ---------- Auth ---------- */
Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'show'])->name('login');
    Route::post('login', [LoginController::class, 'login']);
    Route::get('register', [RegisterController::class, 'show'])->name('register');
    Route::post('register', [RegisterController::class, 'register']);
});
Route::post('logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

/* ---------- User (auth) ---------- */
Route::middleware('auth')->group(function () {
    Route::get('cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('cart/add/{coin}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('cart/{item}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('cart/{item}', [CartController::class, 'remove'])->name('cart.remove');

    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::post('orders/checkout', [OrderController::class, 'checkout'])->name('orders.checkout');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
});

/* ---------- Seller ---------- */
Route::middleware(['auth', 'role:seller'])->prefix('seller')->name('seller.')->group(function () {
    Route::get('/', [Seller\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('coins', Seller\CoinController::class);
    Route::get('orders', [Seller\OrderController::class, 'index'])->name('orders.index');
});

/* ---------- Admin ---------- */
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('banners',       Admin\BannerController::class);
    Route::resource('categories',    Admin\CategoryController::class);
    Route::resource('subsections',   Admin\SubSectionController::class);
    Route::resource('countries',     Admin\CountryController::class);
    Route::resource('denominations', Admin\DenominationController::class);
    Route::resource('coins',         Admin\CoinController::class);
    Route::resource('users',         Admin\UserController::class);
    Route::resource('orders',        Admin\OrderController::class)->only(['index','show','update']);
});
