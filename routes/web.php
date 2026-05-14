<?php

use Illuminate\Auth\Middleware\EnsureTokenIsValid;
use App\Http\Controllers\TranksaksiController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/', [AuthController::class, 'login'])->name('login.attempt');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [ProductController::class, 'index'])->name('dashboard');;
    Route::get('/addProduct', [ProductController::class, 'create'])->name('product.create');
    Route::post('/addProduct', [ProductController::class, 'store'])->name('product.store');
    Route::get('/showProduct', [ProductController::class, 'showProduct'])->name('product.show');
    Route::get('/products/search', [ProductController::class, 'search'])->name('products.search');
    Route::get('/jual_barang', [CartController::class, 'index'])->name('jual.form');
    Route::post('/jual_barang/satuan', [CartController::class, 'jualsatuan'])->name('jual.proses');
    Route::post('/jual_barang/kemasan', [CartController::class, 'jualkemasan'])->name('jual.kemasan');
    Route::post('/jual_barang/grosir', [CartController::class, 'jualgrosir'])->name('jual.grosir');
    Route::get('/transaksi/riwayatTransaksi', [TranksaksiController::class, 'riwayatTransaksi'])->name('riwayat_transaksi');
    Route::get('/edit-produk', function () {
        return view('edit_product');
    })->name('edit-produk');
    Route::get('/transactions', [TranksaksiController::class, 'index'])->name('transactions.index');
    Route::delete('/transactions/{id}', [TranksaksiController::class, 'destroy'])->name('transactions.destroy');
    Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::post('/cart/checkout-print', [CartController::class, 'checkoutAndPrint'])->name('cart.checkout_print');
    Route::get('/cart/struk', [CartController::class, 'showStruk'])->name('cart.struk');
});


Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');
