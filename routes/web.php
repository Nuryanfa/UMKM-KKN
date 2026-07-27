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
Route::get('/produk', [KatalogController::class, 'index'])->name('products.index');
Route::get('/umkm', [UmkmDirectoryController::class, 'index'])->name('umkms.index');
Route::get('/umkm/{slug}', [UmkmDirectoryController::class, 'show'])->name('umkms.show');
Route::get('/galeri', [PublicGalleryController::class, 'index'])->name('gallery.index');
Route::get('/tentang', [PageController::class, 'about'])->name('about');
Route::get('/kontak', [PageController::class, 'contact'])->name('contact');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes (Protected by Auth)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Resource Routes
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('umkms', UmkmController::class)->except(['show']);
    Route::resource('products', ProductController::class)->except(['show']);
    Route::resource('banners', \App\Http\Controllers\Admin\BannerController::class)->except(['show']);
    Route::resource('galleries', \App\Http\Controllers\Admin\GalleryController::class)->except(['show']);
    
    // Settings
    Route::get('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');
});
