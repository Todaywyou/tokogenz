<?php

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FeaturedController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductCatalogController;
use App\Http\Controllers\ServiceCatalogController;
use Illuminate\Support\Facades\Route;

// Public Storefront Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/jasa', [ServiceCatalogController::class, 'index'])->name('services.index');
Route::get('/jasa/kategori/{slug}', [ServiceCatalogController::class, 'category'])->name('services.category');
Route::get('/jasa/{slug}', [ServiceCatalogController::class, 'show'])->name('services.show');

Route::get('/barang', [ProductCatalogController::class, 'index'])->name('products.index');
Route::get('/barang/{slug}', [ProductCatalogController::class, 'show'])->name('products.show');

Route::get('/tentang-kami', [HomeController::class, 'about'])->name('about');
Route::get('/kontak', [HomeController::class, 'contact'])->name('contact');
Route::get('/cari', [HomeController::class, 'search'])->name('search');

// Admin Authentication Routes
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware(['auth', 'admin'])->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('services', ServiceController::class)->except(['show']);
        Route::resource('products', ProductController::class)->except(['show']);
        Route::delete('products/{product}/images/{image}', [ProductController::class, 'destroyImage'])->name('products.images.destroy');
        Route::patch('products/{product}/images/{image}/primary', [ProductController::class, 'setPrimaryImage'])->name('products.images.primary');

        Route::get('/featured', [FeaturedController::class, 'index'])->name('featured.index');
        Route::patch('/featured/products/{product}', [FeaturedController::class, 'toggleProduct'])->name('featured.products.toggle');
        Route::patch('/featured/services/{service}', [FeaturedController::class, 'toggleService'])->name('featured.services.toggle');

        Route::resource('testimonials', TestimonialController::class)->except(['show']);

        Route::get('/settings/website', [SettingController::class, 'website'])->name('settings.website');
        Route::put('/settings/website', [SettingController::class, 'updateWebsite'])->name('settings.website.update');

        Route::get('/settings/contact', [SettingController::class, 'contact'])->name('settings.contact');
        Route::put('/settings/contact', [SettingController::class, 'updateContact'])->name('settings.contact.update');

        Route::get('/settings/social', [SettingController::class, 'social'])->name('settings.social');
        Route::put('/settings/social', [SettingController::class, 'updateSocial'])->name('settings.social.update');

        Route::get('/account', [AccountController::class, 'edit'])->name('account.edit');
        Route::put('/account/profile', [AccountController::class, 'updateProfile'])->name('account.profile');
        Route::put('/account/password', [AccountController::class, 'updatePassword'])->name('account.password');
    });
});
