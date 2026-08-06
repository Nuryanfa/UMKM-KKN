<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\UmkmController;
use App\Http\Controllers\Admin\ProductController;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\UmkmDirectoryController;
use App\Http\Controllers\PublicGalleryController;
use App\Http\Controllers\PageController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/test-db', function() {
    return [
        'products' => \App\Models\Product::count(),
        'first_product' => \App\Models\Product::first(),
    ];
});

Route::get('/produk', [KatalogController::class, 'index'])->name('products.index');
Route::get('/produk/{slug}', [KatalogController::class, 'show'])->name('products.show');
Route::get('/umkm', [UmkmDirectoryController::class, 'index'])->name('umkms.index');
Route::get('/umkm/{slug}', [UmkmDirectoryController::class, 'show'])->name('umkms.show');
Route::get('/galeri', [PublicGalleryController::class, 'index'])->name('gallery.index');
Route::get('/tentang', [PageController::class, 'about'])->name('about');
Route::get('/kontak', [PageController::class, 'contact'])->name('contact');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Cart & Checkout Routes
Route::get('/keranjang', [\App\Http\Controllers\Public\CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/tambah', [\App\Http\Controllers\Public\CartController::class, 'add'])->name('cart.add');
Route::post('/keranjang/replace', [\App\Http\Controllers\Public\CartController::class, 'replace'])->name('cart.replace');
Route::post('/keranjang/update', [\App\Http\Controllers\Public\CartController::class, 'update'])->name('cart.update');
Route::post('/keranjang/hapus', [\App\Http\Controllers\Public\CartController::class, 'remove'])->name('cart.remove');
Route::get('/keranjang/checkout', [\App\Http\Controllers\Public\CartController::class, 'checkout'])->name('cart.checkout');
Route::post('/keranjang/checkout', [\App\Http\Controllers\Public\CartController::class, 'processCheckout'])->name('cart.process');

// Admin Routes (Protected by Auth & Role Admin)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Resource Routes
    Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);
    Route::resource('umkms', App\Http\Controllers\Admin\UmkmController::class);
    Route::resource('products', App\Http\Controllers\Admin\ProductController::class);
    Route::resource('banners', App\Http\Controllers\Admin\BannerController::class);
    Route::resource('users', App\Http\Controllers\Admin\UserController::class);
    Route::resource('galleries', \App\Http\Controllers\Admin\GalleryController::class)->except(['show']);
    Route::resource('orders', \App\Http\Controllers\Admin\OrderController::class)->only(['index', 'show']);
    Route::patch('orders/{order}/status', [\App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    
    // Settings
    Route::get('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');
});
