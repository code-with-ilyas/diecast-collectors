<?php

use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\OfferController as AdminOfferController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\PurchaseController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\SaleController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\BlogController;
use App\Http\Controllers\Public\OfferController as PublicOfferController;
use App\Http\Controllers\Public\ProductController as PublicProductController;
use App\Http\Controllers\Public\ReviewController as PublicReviewController;
use App\Http\Controllers\Public\ShopController;
use Illuminate\Support\Facades\Route;

// ===== PUBLIC ROUTES =====
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');

Route::get('/offers', [PublicOfferController::class, 'index'])->name('offers.index');
Route::get('/offers/{offer:slug}', [PublicOfferController::class, 'show'])->name('offers.show');

Route::get('/product/{slug}', [PublicProductController::class, 'show'])->name('products.show');

// Review spam se bachav: ek IP se 1 minute mein max 3 reviews
Route::post('/reviews', [PublicReviewController::class, 'store'])
    ->middleware('throttle:3,1')
    ->name('reviews.store');

// ✅ BLOG ROUTES
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

// ===== ADMIN DASHBOARD =====
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'admin'])
    ->name('dashboard');

// ===== ADMIN PANEL =====
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('products', AdminProductController::class);
    Route::get('products/{product}/gallery', [AdminProductController::class, 'gallery'])->name('products.gallery');

    Route::resource('categories', CategoryController::class);
    Route::resource('brands', BrandController::class);
    Route::resource('sales', SaleController::class);
    Route::get('sales/{sale}/invoice', [InvoiceController::class, 'preview'])->name('sales.invoice.preview');
    Route::get('sales/{sale}/invoice/download', [InvoiceController::class, 'download'])->name('sales.invoice.download');

    Route::resource('purchases', PurchaseController::class);
    Route::resource('offers', AdminOfferController::class);
    Route::delete('offers/items/{item}', [AdminOfferController::class, 'destroyItem'])->name('offers.items.destroy');

    Route::get('reports/profit', [ReportController::class, 'profit'])->name('reports.profit');

    // ✅ Blog management
    Route::resource('posts', AdminPostController::class);

    // Reviews
    Route::get('reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::post('reviews/{review}/approve', [AdminReviewController::class, 'approve'])->name('reviews.approve');
    Route::post('reviews/{review}/reject', [AdminReviewController::class, 'reject'])->name('reviews.reject');
    Route::post('reviews/{review}/feature', [AdminReviewController::class, 'feature'])->name('reviews.feature');
    Route::delete('reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');

    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
});

// ===== PROFILE =====
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar.update');
    Route::delete('/profile/avatar', [ProfileController::class, 'destroyAvatar'])->name('profile.avatar.destroy');
});

require __DIR__.'/auth.php';