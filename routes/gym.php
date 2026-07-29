<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GymHomeController;
use App\Http\Controllers\GymAboutController;
use App\Http\Controllers\GymPackageController;
use App\Http\Controllers\GymCheckoutController;
use App\Http\Controllers\GymVideoController;
use App\Http\Controllers\GymVideoPlayerController;
use App\Http\Controllers\GymDashboardController;
use App\Http\Controllers\GymProfileController;
use App\Http\Controllers\GymOnboardingController;
use App\Http\Controllers\GymOrderController;

// Public
Route::get('/', [GymHomeController::class, 'index'])->name('home');
Route::get('/about', [GymAboutController::class, 'index'])->name('about');
Route::get('/packages', [GymPackageController::class, 'index'])->name('packages.index');
Route::get('/packages/{slug}', [GymPackageController::class, 'show'])->name('packages.show');
Route::get('/videos', [GymVideoController::class, 'index'])->name('videos.index');
Route::get('/videos/{video:slug}', [GymVideoController::class, 'show'])->name('videos.show');
Route::get('/videos/{video:slug}/related', [GymVideoController::class, 'related'])->name('videos.related');

// Member routes
Route::middleware([
    'auth',
    'verified',
    'account.active',
])->prefix('member')->name('member.')->group(function () {

    Route::get('/dashboard', [GymDashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [GymProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [GymProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/photo', [GymProfileController::class, 'updatePhoto'])->name('profile.updatePhoto');

    Route::get('/profile/photos', [GymProfileController::class, 'photos'])->name('profile.photos');
    Route::post('/profile/photos', [GymProfileController::class, 'storePhotos'])->name('profile.photos.store');

    Route::get('/onboarding', [GymOnboardingController::class, 'show'])->name('onboarding.show');
    Route::post('/onboarding', [GymOnboardingController::class, 'submit'])->name('onboarding.submit');

    Route::get('/checkout/{package}', [GymCheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout/{package}/discount', [GymCheckoutController::class, 'applyDiscount'])->name('checkout.discount');
    Route::post('/checkout/{package}', [GymCheckoutController::class, 'process'])->name('checkout.process');

    Route::get('/watch/{video:slug}', [GymVideoPlayerController::class, 'play'])->name('videos.play');
    Route::post('/watch/{video}/progress', [GymVideoPlayerController::class, 'updateProgress'])->name('videos.progress');
    Route::post('/watch/{video}/complete', [GymVideoPlayerController::class, 'complete'])->name('videos.complete');

    Route::get('/orders', [GymOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [GymOrderController::class, 'show'])->name('orders.show');
});

// Backward compatibility: redirect old /dashboard to member dashboard
Route::middleware('auth')->get('/dashboard', function () {
    return redirect()->route('member.dashboard');
})->name('dashboard');

// Backward compatibility: redirect old profile.complete to profile.edit
Route::middleware('auth')->get('/member/profile/complete', function () {
    return redirect()->route('member.profile.edit');
})->name('profile.complete');
