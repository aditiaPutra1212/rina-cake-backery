<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\CartController;

Route::get('/', function () {
    $products = DB::table('products')->get();
    return view('welcome', compact('products'));
});

Route::get('/products', function () {
    $products = DB::table('products')->get();
    return view('products', compact('products'));
});

Route::get('/product/{id}', function ($id) {
    $product = DB::table('products')->find($id);
    return view('detail', compact('product'));
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/manual', function () {
    return view('manual');
});

Route::get('/checkout-success', function () {
    session()->forget('cart'); // Clear the cart when success page is reached
    return view('success');
});

Route::get('cart', [CartController::class, 'cart'])->name('cart');
Route::get('add-to-cart/{id}', [CartController::class, 'addToCart'])->name('add.to.cart');
Route::patch('update-cart', [CartController::class, 'update'])->name('update.cart');
Route::delete('remove-from-cart', [CartController::class, 'remove'])->name('remove.from.cart');
Route::get('checkout', [CartController::class, 'checkout'])->name('checkout');
