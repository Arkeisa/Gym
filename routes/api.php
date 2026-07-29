<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\HealthController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\GalleryController;
use App\Http\Controllers\Api\V1\CartController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\DiscountController as DiscountValidateController;
use App\Http\Controllers\Api\V1\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Api\V1\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Api\V1\Admin\UserController as AdminUserController;
use App\Http\Controllers\Api\V1\Admin\DiscountController as AdminDiscountController;
use App\Http\Controllers\Api\V1\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Api\V1\Admin\NotificationController as AdminNotificationController;

Route::get('/health', [HealthController::class, 'index'])->name('api.health');

// ─── Public Routes (no auth required) ───────────────────────────
Route::prefix('v1')->group(function () {
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{id}', [ProductController::class, 'show']);
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/gallery', [GalleryController::class, 'index']);
});

// ─── Auth Routes (throttled) ────────────────────────────────────
Route::middleware('throttle:5,1')->group(function () {
    Route::post('/v1/auth/register', [AuthController::class, 'register']);
    Route::post('/v1/auth/login', [AuthController::class, 'login']);
    Route::post('/v1/auth/forgot-password', [AuthController::class, 'forgotPassword']);
});

// ─── Protected Routes (auth required) ───────────────────────────
Route::middleware('auth:sanctum')->prefix('v1')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::put('/auth/profile', [AuthController::class, 'updateProfile']);
    Route::put('/auth/password', [AuthController::class, 'changePassword']);

    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart/add/{foodId}', [CartController::class, 'add']);
    Route::put('/cart/{id}', [CartController::class, 'update']);
    Route::delete('/cart/{id}', [CartController::class, 'remove']);
    Route::delete('/cart', [CartController::class, 'clear']);

    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::post('/orders/{id}/cancel', [OrderController::class, 'cancel']);

    Route::post('/discounts/validate', [DiscountValidateController::class, 'validateCode']);

    // ─── Admin Routes ────────────────────────────────────────
    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::get('/products', [AdminProductController::class, 'index']);
        Route::post('/products', [AdminProductController::class, 'store']);
        Route::put('/products/{id}', [AdminProductController::class, 'update']);
        Route::delete('/products/{id}', [AdminProductController::class, 'destroy']);

        Route::get('/orders', [AdminOrderController::class, 'index']);
        Route::get('/orders/{id}', [AdminOrderController::class, 'show']);
        Route::patch('/orders/{id}/status', [AdminOrderController::class, 'updateStatus']);

        Route::get('/users', [AdminUserController::class, 'index']);
        Route::get('/users/{id}', [AdminUserController::class, 'show']);
        Route::put('/users/{id}', [AdminUserController::class, 'update']);
        Route::delete('/users/{id}', [AdminUserController::class, 'destroy']);

        Route::get('/discounts', [AdminDiscountController::class, 'index']);
        Route::post('/discounts', [AdminDiscountController::class, 'store']);
        Route::put('/discounts/{id}', [AdminDiscountController::class, 'update']);
        Route::delete('/discounts/{id}', [AdminDiscountController::class, 'destroy']);
        Route::post('/discounts/{id}/toggle', [AdminDiscountController::class, 'toggleActive']);

        Route::get('/gallery', [AdminGalleryController::class, 'index']);
        Route::post('/gallery', [AdminGalleryController::class, 'store']);
        Route::delete('/gallery/{id}', [AdminGalleryController::class, 'destroy']);

        Route::get('/notifications/unread-count', [AdminNotificationController::class, 'unreadCount']);
        Route::get('/notifications/unseen-order-ids', [AdminNotificationController::class, 'unseenOrderIds']);
        Route::post('/notifications/order/{orderId}/mark-reviewed', [AdminNotificationController::class, 'markReviewed']);
    });
});
