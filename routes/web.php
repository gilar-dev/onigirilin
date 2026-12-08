<?php

use App\Http\Controllers\Admin\AuthenticatedSessionController;
use App\Http\Controllers\Admin\BundleController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\ReviewInvitationController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\Storefront\CustomerReviewController;
use App\Http\Controllers\Storefront\LandingPageController;
use App\Http\Controllers\Storefront\PublishedReviewController;
use Illuminate\Support\Facades\Route;

/**
 * Public routes where anyone can access it
 */
Route::get('/', LandingPageController::class)->name('home');
Route::get('/sitemap', [SitemapController::class, 'index'])->name('sitemap.index');
Route::get('/sitemap.xml', [SitemapController::class, 'xml'])->name('sitemap');
Route::get('/products', [LandingPageController::class, 'products'])->name('products.index');
Route::get('/bundles', [LandingPageController::class, 'bundles'])->name('bundles.index');
Route::get('/reviews', PublishedReviewController::class)->name('reviews.index');
Route::get('/review/{token}', [CustomerReviewController::class, 'show'])->where('token', '[a-f0-9]{64}')->name('customer-reviews.show');
Route::post('/review/{token}', [CustomerReviewController::class, 'store'])->where('token', '[a-f0-9]{64}')->middleware('throttle:20,1')->name('customer-reviews.store');

/**
 * Add 'guest' middleware for those who isn't logged in yet
 * when trying to access '/admin' route
 */
Route::middleware('guest')->group(function (): void {
    Route::get('/admin/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/admin/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

/**
 * Routes only for user who already logged in and has role 'admin'
 */
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('products', ProductController::class)->only(['index', 'create', 'store', 'edit', 'update']);
    Route::resource('bundles', BundleController::class)->only(['index', 'create', 'store', 'edit', 'update']);
    Route::get('promotions', [PromotionController::class, 'index'])->name('promotions.index');
    Route::get('reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::post('review-invitations', ReviewInvitationController::class)->name('review-invitations.store');
    Route::patch('reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.delete');
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});

/**
 * Redirect to main home page '/' when given route is unavailable
 */
Route::fallback(fn() => redirect()->route('home'));
