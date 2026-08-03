<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GymHomeController;
use Illuminate\Support\Facades\View;
use App\Http\Controllers\GymAboutController;
use App\Http\Controllers\GymPageController;
use App\Http\Controllers\GymPackageController;
use App\Http\Controllers\GymCheckoutController;
use App\Http\Controllers\GymVideoCheckoutController;
use App\Http\Controllers\GymCartController;
use App\Http\Controllers\GymVideoController;
use App\Http\Controllers\GymVideoPlayerController;
use App\Http\Controllers\MediaStreamController;
use App\Http\Controllers\GymDashboardController;
use App\Http\Controllers\GymMemberPackageController;
use App\Http\Controllers\WeightEntryController;
use App\Http\Controllers\GymProfileController;
use App\Http\Controllers\GymOnboardingController;
use App\Http\Controllers\GymOrderController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminPackageController;
use App\Http\Controllers\Admin\AdminVideoController;
use App\Http\Controllers\Admin\VideoUploadController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminDiscountController;
use App\Http\Controllers\Admin\AdminSubscriptionController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminManualAccessController;
use App\Http\Controllers\Admin\AdminThemeController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\AdminNotificationController;
use App\Http\Controllers\Admin\AdminPageContentController;
use App\Http\Controllers\VideoCommentController;
use App\Http\Controllers\AdminCommentController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [GymHomeController::class, 'index'])->name('home');

Route::get('/threads-diagnostic', function () {
    return View::make('gym.diagnostic.threads-test');
});
Route::get('/about', [GymAboutController::class, 'index'])->name('about');
Route::get('/packages', [GymPackageController::class, 'index'])->name('packages.index');
Route::get('/packages/{slug}', [GymPackageController::class, 'show'])->name('packages.show');
Route::get('/videos', [GymVideoController::class, 'index'])->name('videos.index');
Route::get('/videos/{video:slug}', [GymVideoController::class, 'show'])->name('videos.show');
Route::get('/videos/{video:slug}/related', [GymVideoController::class, 'related'])->name('videos.related');

Route::get('/videos/{video}/comments', [VideoCommentController::class, 'index'])->name('videos.comments.index');
Route::post('/videos/{video}/comments', [VideoCommentController::class, 'store'])->name('videos.comments.store');
Route::delete('/videos/{video}/comments/{comment}', [VideoCommentController::class, 'destroy'])->name('videos.comments.destroy');

/*
|--------------------------------------------------------------------------
| Media Streaming (Protected)
|--------------------------------------------------------------------------
*/
Route::get('/media/video/{video}/stream', [MediaStreamController::class, 'stream'])->name('media.stream')->middleware('signed');

/*
|--------------------------------------------------------------------------
| Static Pages
|--------------------------------------------------------------------------
*/

Route::get('/terms', [GymPageController::class, 'terms'])->name('terms');
Route::get('/privacy', [GymPageController::class, 'privacy'])->name('privacy');
Route::redirect('/laws', '/terms', 301)->name('laws');

Route::get('/aboutus', function () {
    return view('pages.aboutus');
})->name('aboutus');

Route::get('/payment', function () {
    return view('pages.payment');
})->name('payment');

Route::get('/contact', [GymPageController::class, 'contact'])->name('contact');

// Cart count (public for header badge)
Route::get('/cart/count', [GymCartController::class, 'count'])->name('cart.count');

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');

Route::get('/forgot-password', [AuthController::class, 'showForgotForm'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->middleware('throttle:3,1')->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

/*
|--------------------------------------------------------------------------
| Member Routes
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'verified',
    'account.active',
])->prefix('member')->name('member.')->group(function () {

    Route::get('/dashboard', [GymDashboardController::class, 'index'])->name('dashboard');

    // Member package learning workspace (must precede no-parameter member routes only)
    Route::get('/packages/{package:slug}', [GymMemberPackageController::class, 'show'])->name('packages.show');

    // Weight history
    Route::post('/weight', [WeightEntryController::class, 'store'])->name('weight.store');

    Route::get('/profile', [GymProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [GymProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/photo', [GymProfileController::class, 'updatePhoto'])->name('profile.updatePhoto');

    Route::get('/onboarding', [GymOnboardingController::class, 'show'])->name('onboarding.show');
    Route::post('/onboarding', [GymOnboardingController::class, 'submit'])->name('onboarding.submit');

    // Cart-based checkout (canonical) — must precede {package} routes
    Route::get('/checkout', [GymCheckoutController::class, 'showCart'])->name('checkout.show');
    Route::post('/checkout/process', [GymCheckoutController::class, 'processCart'])->name('checkout.process');

    // Single-package checkout (from package page)
    Route::get('/checkout/{package}', [GymCheckoutController::class, 'show'])->name('checkout.package.show');
    Route::post('/checkout/{package}/discount', [GymCheckoutController::class, 'applyDiscount'])->name('checkout.package.discount');
    Route::post('/checkout/{package}', [GymCheckoutController::class, 'processPackage'])->name('checkout.package.process');

    // Single-video checkout
    Route::get('/checkout/video/{video:slug}', [GymVideoCheckoutController::class, 'show'])->name('checkout.video.show');
    Route::post('/checkout/video/{video:slug}', [GymVideoCheckoutController::class, 'process'])->name('checkout.video.process');

    // Payment pages
    Route::get('/payment', [GymCheckoutController::class, 'showPayment'])->name('payment.show');
    Route::get('/payment/success', [GymCheckoutController::class, 'success'])->name('payment.success');

    // Cart-based discount (no package parameter)
    Route::post('/checkout/discount', [GymCheckoutController::class, 'applyDiscount'])->name('checkout.discount');

    // Test payment routes
    Route::middleware('test.payment')->group(function () {
        Route::get('/payment/test/{order}', [GymCheckoutController::class, 'showTestPayment'])->name('payment.test.show');
        Route::post('/payment/test/{order}/success', [GymCheckoutController::class, 'testSuccess'])->name('payment.test.success');
        Route::post('/payment/test/{order}/fail', [GymCheckoutController::class, 'testFail'])->name('payment.test.fail');
        Route::post('/payment/test/{order}/cancel', [GymCheckoutController::class, 'testCancel'])->name('payment.test.cancel');
    });

    Route::get('/cart', [GymCartController::class, 'index'])->name('cart.index');
    Route::post('/cart/discount', [GymCartController::class, 'applyDiscount'])->name('cart.discount');
    Route::delete('/cart/discount', [GymCartController::class, 'removeDiscount'])->name('cart.discount.remove');
    Route::post('/cart/{package}', [GymCartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/{package}', [GymCartController::class, 'remove'])->name('cart.remove');
    Route::delete('/cart', [GymCartController::class, 'clear'])->name('cart.clear');

    Route::get('/watch/{video:slug}', [GymVideoPlayerController::class, 'play'])->name('videos.play');
    Route::get('/watch/{video}/manifest', [GymVideoPlayerController::class, 'manifest'])->name('videos.manifest');
    Route::post('/watch/{video}/progress', [GymVideoPlayerController::class, 'updateProgress'])->name('videos.progress');
    Route::post('/watch/{video}/complete', [GymVideoPlayerController::class, 'complete'])->name('videos.complete');

    Route::get('/orders', [GymOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [GymOrderController::class, 'show'])->name('orders.show');

});

/*
|--------------------------------------------------------------------------
| Backward Compatibility Redirects
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'account.active'])->post('/checkout/initiate', [GymCheckoutController::class, 'initiate'])->name('checkout.initiate');

Route::get('/payment/callback', [GymCheckoutController::class, 'callback'])->name('payment.callback');
Route::get('/payment/success', [GymCheckoutController::class, 'success'])->name('payment.success');
Route::get('/payment/failure', [GymCheckoutController::class, 'failure'])->name('payment.failure');

Route::middleware('auth')->get('/dashboard', function () {
    return redirect()->route('member.dashboard');
})->name('dashboard');

Route::middleware('auth')->get('/member/profile/complete', function () {
    return redirect()->route('member.profile.edit');
})->name('profile.complete');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('packages', AdminPackageController::class)->except(['show']);
    Route::patch('packages/{package}/toggle-featured', [AdminPackageController::class, 'toggleFeatured'])->name('packages.toggleFeatured');
    Route::patch('packages/{package}/toggle-active', [AdminPackageController::class, 'toggleActive'])->name('packages.toggleActive');

    Route::get('videos/processing-status', [AdminVideoController::class, 'processingStatus'])->name('videos.processingStatus');
    Route::resource('videos', AdminVideoController::class);
    Route::patch('videos/{video}/toggle-published', [AdminVideoController::class, 'togglePublished'])->name('videos.togglePublished');
    Route::delete('videos/{video}/cover', [AdminVideoController::class, 'destroyCover'])->name('videos.destroyCover');
    Route::post('videos/{video}/process', [AdminVideoController::class, 'triggerProcessing'])->name('videos.process');
    Route::post('videos/{video}/retry-processing', [AdminVideoController::class, 'retryProcessing'])->name('videos.retryProcessing');

    Route::prefix('videos/upload')->name('videos.upload.')->group(function () {
        Route::post('cover', [VideoUploadController::class, 'uploadCover'])->name('cover');
        Route::post('session', [VideoUploadController::class, 'startSession'])->name('start');
        Route::post('{session}/chunk', [VideoUploadController::class, 'uploadChunk'])->name('chunk');
        Route::get('{session}/status', [VideoUploadController::class, 'sessionStatus'])->name('status');
        Route::post('{session}/complete', [VideoUploadController::class, 'completeSession'])->name('complete');
        Route::delete('{session}', [VideoUploadController::class, 'cancelSession'])->name('cancel');
    });

    Route::resource('categories', AdminCategoryController::class);
    Route::patch('categories/{category}/toggle-active', [AdminCategoryController::class, 'toggleActive'])->name('categories.toggleActive');
    Route::post('categories/reorder', [AdminCategoryController::class, 'reorder'])->name('categories.reorder');

    Route::resource('discounts', AdminDiscountController::class)->except(['show']);
    Route::patch('discounts/{discount}/toggle-active', [AdminDiscountController::class, 'toggleActive'])->name('discounts.toggleActive');

    Route::get('subscriptions', [AdminSubscriptionController::class, 'index'])->name('subscriptions.index');
    Route::get('subscriptions/{subscription}', [AdminSubscriptionController::class, 'show'])->name('subscriptions.show');
    Route::post('subscriptions/{subscription}/activate', [AdminSubscriptionController::class, 'activate'])->name('subscriptions.activate');
    Route::post('subscriptions/{subscription}/pause', [AdminSubscriptionController::class, 'pause'])->name('subscriptions.pause');
    Route::post('subscriptions/{subscription}/resume', [AdminSubscriptionController::class, 'resume'])->name('subscriptions.resume');
    Route::post('subscriptions/{subscription}/cancel', [AdminSubscriptionController::class, 'cancel'])->name('subscriptions.cancel');
    Route::post('subscriptions/{subscription}/extend', [AdminSubscriptionController::class, 'extend'])->name('subscriptions.extend');

    Route::post('users/{user}/suspend', [AdminUserController::class, 'suspend'])->name('users.suspend');
    Route::post('users/{user}/reactivate', [AdminUserController::class, 'reactivate'])->name('users.reactivate');
    Route::delete('users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    Route::delete('users/{user}/purge', [AdminUserController::class, 'purge'])->name('users.purge');

    Route::get('manual-access', [AdminManualAccessController::class, 'index'])->name('manualAccess.index');
    Route::post('manual-access', [AdminManualAccessController::class, 'store'])->name('manualAccess.store');
    Route::delete('manual-access/{grant}', [AdminManualAccessController::class, 'destroy'])->name('manualAccess.destroy');
    Route::get('manual-access/history/{user}', [AdminManualAccessController::class, 'history'])->name('manualAccess.history');

    Route::get('theme', [AdminThemeController::class, 'show'])->name('theme.show');
    Route::put('theme', [AdminThemeController::class, 'update'])->name('theme.update');
    Route::post('theme/clear-cache', [AdminThemeController::class, 'clearCache'])->name('theme.clearCache');

    Route::get('reports/revenue', [AdminReportController::class, 'revenue'])->name('reports.revenue');
    Route::get('reports/membership', [AdminReportController::class, 'membership'])->name('reports.membership');
    Route::get('reports/video-views', [AdminReportController::class, 'videoViews'])->name('reports.videoViews');

    Route::get('notifications', [AdminNotificationController::class, 'index'])->name('notifications.index');
    Route::get('notifications/unread-count', [AdminNotificationController::class, 'unreadCount'])->name('notifications.unreadCount');
    Route::post('notifications/{id}/mark-read', [AdminNotificationController::class, 'markRead'])->name('notifications.markRead');
    Route::post('notifications/mark-all-read', [AdminNotificationController::class, 'markAllRead'])->name('notifications.markAllRead');

    Route::patch('videos/{video}/comments', [AdminCommentController::class, 'toggleComments'])->name('videos.comments.toggle');

    Route::resource('pages', AdminPageContentController::class);
});
