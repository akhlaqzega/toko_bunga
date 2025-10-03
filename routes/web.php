<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\UserOrderController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ======================================================================
// == RUTE PUBLIK (Bisa diakses semua orang)                           ==
// ======================================================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [HomeController::class, 'products'])->name('products.index');
Route::get('/products/{product}', [HomeController::class, 'show'])->name('products.show');


// ======================================================================
// == RUTE AUTENTIKASI (Wajib Login)                                   ==
// ======================================================================
Route::middleware('auth')->group(function () {
    
    // Rute Profil Bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rute untuk Keranjang Belanja
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cart}', [CartController::class, 'destroy'])->name('cart.destroy');

    // Rute untuk Checkout
    Route::post('/checkout', [CheckoutController::class, 'checkoutFromCart'])->name('checkout.fromCart');
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout/place-order', [CheckoutController::class, 'placeOrder'])->name('checkout.placeOrder');

    // Rute untuk Riwayat Pesanan User
    Route::get('/my-orders', [UserOrderController::class, 'index'])->name('orders.my');
    Route::get('/order/success', function () {
        if (!session('order')) { return redirect()->route('home'); }
        return view('public.order-success', ['order' => session('order')]);
    })->name('order.success');
});


// ======================================================================
// == RUTE PANEL ADMIN (Wajib Login & Role Admin)                      ==
// ======================================================================
Route::middleware(['auth', 'is_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('products', ProductController::class);
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
});


// ======================================================================
// == "RESEPSIONIS" / PENGALIH SETELAH LOGIN                           ==
// ======================================================================
Route::get('/dashboard', function () {
    if (Auth::user()->role === 'admin') {
        return redirect()->route('admin.dashboard'); // Arahkan admin ke panelnya
    }
    return redirect()->route('home'); // Arahkan user biasa ke homepage
})->middleware(['auth', 'verified'])->name('dashboard');


// Route Autentikasi Bawaan Breeze (Login, Register, dll)
require __DIR__.'/auth.php';