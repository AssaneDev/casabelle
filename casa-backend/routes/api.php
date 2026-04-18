<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\BrandController;
use App\Http\Controllers\Api\V1\CartController;
use App\Http\Controllers\Api\V1\CheckoutController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\ScrollVideoController;
use App\Http\Controllers\Api\V1\SearchController;
use App\Http\Controllers\Api\V1\ContentController;
use App\Http\Controllers\Api\V1\ShippingController;
use App\Http\Controllers\Api\V1\ReviewController;
use App\Http\Controllers\Api\V1\WishlistController;
use App\Http\Controllers\Api\V1\AddressController;
use App\Http\Controllers\Api\V1\LoyaltyController;
use App\Http\Controllers\Api\V1\NewsletterController;
use App\Http\Controllers\Webhooks\StripeWebhookController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Catalog - Public
    Route::get('products', [ProductController::class, 'index']);
    Route::get('products/{slug}', [ProductController::class, 'show']);
    Route::get('products/{id}/related', [ProductController::class, 'related']);
    Route::get('products/{productId}/reviews', [ReviewController::class, 'index']);
    Route::get('categories', [CategoryController::class, 'index']);
    Route::get('categories/{slug}/products', [CategoryController::class, 'products']);
    Route::get('brands', [BrandController::class, 'index']);
    Route::get('brands/{slug}/products', [BrandController::class, 'products']);
    Route::get('search', SearchController::class);

    // Scroll & Shop
    Route::get('scroll-shop/feed', [ScrollVideoController::class, 'feed']);
    Route::post('scroll-shop/{id}/like', [ScrollVideoController::class, 'like']);

    // Content
    Route::get('banners', [ContentController::class, 'banners']);
    Route::get('pages/{slug}', [ContentController::class, 'page']);
    Route::get('faqs', [ContentController::class, 'faqs']);
    Route::get('shipping/rates', [ShippingController::class, 'rates']);

    // Cart - Public
    Route::post('cart', [CartController::class, 'store']);
    Route::get('cart/{uuid}', [CartController::class, 'show']);
    Route::post('cart/{uuid}/items', [CartController::class, 'addItem']);
    Route::put('cart/{uuid}/items/{id}', [CartController::class, 'updateItem']);
    Route::delete('cart/{uuid}/items/{id}', [CartController::class, 'removeItem']);
    Route::post('cart/{uuid}/coupon', [CartController::class, 'applyCoupon']);
    Route::delete('cart/{uuid}/coupon', [CartController::class, 'removeCoupon']);

    // Auth - Public
    Route::post('auth/register', [AuthController::class, 'register']);
    Route::post('auth/login', [AuthController::class, 'login']);
    Route::post('auth/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('auth/reset-password', [AuthController::class, 'resetPassword']);
    Route::post('newsletter/subscribe', [NewsletterController::class, 'subscribe']);
    Route::post('newsletter/unsubscribe', [NewsletterController::class, 'unsubscribe']);

    // Auth - Protected
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::get('auth/me', [AuthController::class, 'me']);
        Route::put('auth/profile', [AuthController::class, 'updateProfile']);
        Route::put('auth/change-password', [AuthController::class, 'changePassword']);

        Route::get('addresses', [AddressController::class, 'index']);
        Route::post('addresses', [AddressController::class, 'store']);
        Route::put('addresses/{id}', [AddressController::class, 'update']);
        Route::delete('addresses/{id}', [AddressController::class, 'destroy']);

        Route::get('wishlist', [WishlistController::class, 'index']);
        Route::post('wishlist/{productId}', [WishlistController::class, 'toggle']);
        Route::delete('wishlist/{productId}', [WishlistController::class, 'destroy']);

        Route::post('checkout/summary', [CheckoutController::class, 'initiate']);
        Route::post('checkout', [CheckoutController::class, 'process']);

        Route::get('orders', [OrderController::class, 'index']);
        Route::get('orders/{reference}', [OrderController::class, 'show']);
        Route::post('orders/{reference}/cancel', [OrderController::class, 'cancel']);
        Route::post('orders/{reference}/return', [OrderController::class, 'createReturn']);

        Route::post('products/{productId}/reviews', [ReviewController::class, 'store']);

        Route::get('loyalty', [LoyaltyController::class, 'index']);
    });

    // ─── Admin API ────────────────────────────────────────────────────────────────
    Route::prefix('admin')->name('admin.')->group(function () {
        // Auth (public)
        Route::post('login', [\App\Http\Controllers\Api\Admin\AuthController::class, 'login'])->name('login');

        // Protected admin routes
        Route::middleware(['auth:sanctum', \App\Http\Middleware\AdminMiddleware::class])->group(function () {
            Route::post('logout', [\App\Http\Controllers\Api\Admin\AuthController::class, 'logout']);
            Route::get('me', [\App\Http\Controllers\Api\Admin\AuthController::class, 'me']);

            // Stats
            Route::get('stats', [\App\Http\Controllers\Api\Admin\StatsController::class, 'overview']);

            // Products
            Route::get('products', [\App\Http\Controllers\Api\Admin\ProductController::class, 'index']);
            Route::post('products', [\App\Http\Controllers\Api\Admin\ProductController::class, 'store']);
            Route::get('products/{product}', [\App\Http\Controllers\Api\Admin\ProductController::class, 'show']);
            Route::put('products/{product}', [\App\Http\Controllers\Api\Admin\ProductController::class, 'update']);
            Route::delete('products/{product}', [\App\Http\Controllers\Api\Admin\ProductController::class, 'destroy']);
            Route::post('products/{product}/images', [\App\Http\Controllers\Api\Admin\ProductController::class, 'uploadImage']);
            Route::delete('products/{product}/images/{image}', [\App\Http\Controllers\Api\Admin\ProductController::class, 'deleteImage']);

            // Orders
            Route::get('orders', [\App\Http\Controllers\Api\Admin\OrderController::class, 'index']);
            Route::get('orders/{order}', [\App\Http\Controllers\Api\Admin\OrderController::class, 'show']);
            Route::patch('orders/{order}/status', [\App\Http\Controllers\Api\Admin\OrderController::class, 'updateStatus']);

            // Customers
            Route::get('customers', [\App\Http\Controllers\Api\Admin\CustomerController::class, 'index']);
            Route::get('customers/{customer}', [\App\Http\Controllers\Api\Admin\CustomerController::class, 'show']);
            Route::put('customers/{customer}', [\App\Http\Controllers\Api\Admin\CustomerController::class, 'update']);

            // Scroll & Shop
            Route::get('scroll-videos', [\App\Http\Controllers\Api\Admin\ScrollVideoController::class, 'index']);
            Route::post('scroll-videos', [\App\Http\Controllers\Api\Admin\ScrollVideoController::class, 'store']);
            Route::get('scroll-videos/{scrollVideo}', [\App\Http\Controllers\Api\Admin\ScrollVideoController::class, 'show']);
            Route::put('scroll-videos/{scrollVideo}', [\App\Http\Controllers\Api\Admin\ScrollVideoController::class, 'update']);
            Route::delete('scroll-videos/{scrollVideo}', [\App\Http\Controllers\Api\Admin\ScrollVideoController::class, 'destroy']);
            Route::post('scroll-videos/{scrollVideo}/products', [\App\Http\Controllers\Api\Admin\ScrollVideoController::class, 'syncProducts']);

            // Content
            Route::get('banners', [\App\Http\Controllers\Api\Admin\ContentController::class, 'banners']);
            Route::post('banners', [\App\Http\Controllers\Api\Admin\ContentController::class, 'storeBanner']);
            Route::put('banners/{banner}', [\App\Http\Controllers\Api\Admin\ContentController::class, 'updateBanner']);
            Route::delete('banners/{banner}', [\App\Http\Controllers\Api\Admin\ContentController::class, 'destroyBanner']);
            Route::post('banners/upload-image', [\App\Http\Controllers\Api\Admin\ContentController::class, 'uploadBannerImage']);

            Route::get('cms-pages', [\App\Http\Controllers\Api\Admin\ContentController::class, 'pages']);
            Route::post('cms-pages', [\App\Http\Controllers\Api\Admin\ContentController::class, 'storePage']);
            Route::put('cms-pages/{cmsPage}', [\App\Http\Controllers\Api\Admin\ContentController::class, 'updatePage']);
            Route::delete('cms-pages/{cmsPage}', [\App\Http\Controllers\Api\Admin\ContentController::class, 'destroyPage']);

            Route::get('faqs', [\App\Http\Controllers\Api\Admin\ContentController::class, 'faqs']);
            Route::post('faqs', [\App\Http\Controllers\Api\Admin\ContentController::class, 'storeFaq']);
            Route::put('faqs/{faq}', [\App\Http\Controllers\Api\Admin\ContentController::class, 'updateFaq']);
            Route::delete('faqs/{faq}', [\App\Http\Controllers\Api\Admin\ContentController::class, 'destroyFaq']);
        });
    });
});

// Webhooks (no Sanctum auth, signature verified in controller)
Route::post('webhooks/stripe', [StripeWebhookController::class, 'handle']);
