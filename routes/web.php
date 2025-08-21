<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\PurchaseDetailController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SaleDetailController;
use App\Http\Controllers\StockLogController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\HomeController;

Route::get('/', function () {
    return view('dashboard.index');
});

Auth::routes(['verify' => true]);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified']);

// Rute fallback (jika user tidak punya akses)
Route::fallback(function () {
    return redirect('/')->with('error', 'Halaman tidak ditemukan.');
});


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::resource('customers', App\Http\Controllers\CustomerController::class);
Route::resource('categories', App\Http\Controllers\CategoryController::class);
Route::resource('products', App\Http\Controllers\ProductController::class);
Route::resource('purchases', App\Http\Controllers\PurchaseController::class);
Route::resource('purchasedetail', App\Http\Controllers\PurchaseDetailController::class);
Route::resource('sales', App\Http\Controllers\SaleController::class);
Route::resource('saledetail', App\Http\Controllers\SaleDetailController::class);
Route::resource('stocklogs', App\Http\Controllers\StockLogController::class);
Route::resource('users', App\Http\Controllers\UserController::class);
Route::resource('transactions', App\Http\Controllers\TransactionController::class);


