<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\GymPackageController as ApiGymPackageController;
use App\Http\Controllers\Api\V1\GymVideoController as ApiGymVideoController;
use App\Http\Controllers\Api\V1\GymSubscriptionController;
use App\Http\Controllers\Api\V1\GymCheckoutController as ApiGymCheckoutController;
use App\Http\Controllers\Api\V1\GymWatchController;
use App\Http\Controllers\Api\V1\GymDashboardController as ApiGymDashboardController;
use App\Http\Controllers\Api\V1\GymProfileController as ApiGymProfileController;
use App\Http\Controllers\Api\V1\GymPhotoController;
use App\Http\Controllers\Api\V1\GymOnboardingController as ApiGymOnboardingController;

// Public
Route::get('gym/packages', [ApiGymPackageController::class, 'index'])->name('api.gym.packages.index');
Route::get('gym/packages/{slug}', [ApiGymPackageController::class, 'show'])->name('api.gym.packages.show');
Route::get('gym/videos', [ApiGymVideoController::class, 'index'])->name('api.gym.videos.index');
Route::get('gym/videos/{video:slug}', [ApiGymVideoController::class, 'show'])->name('api.gym.videos.show');
Route::get('gym/videos/{video:slug}/related', [ApiGymVideoController::class, 'related'])->name('api.gym.videos.related');

// Auth
Route::middleware('auth:sanctum')->group(function () {
    Route::get('gym/dashboard', [ApiGymDashboardController::class, 'index'])->name('api.gym.dashboard');
    Route::get('gym/profile', [ApiGymProfileController::class, 'show'])->name('api.gym.profile.show');
    Route::put('gym/profile', [ApiGymProfileController::class, 'update'])->name('api.gym.profile.update');
    Route::get('gym/subscriptions', [GymSubscriptionController::class, 'index'])->name('api.gym.subscriptions.index');
    Route::get('gym/subscriptions/{subscription}', [GymSubscriptionController::class, 'show'])->name('api.gym.subscriptions.show');
    Route::post('gym/checkout/{package}', [ApiGymCheckoutController::class, 'process'])->name('api.gym.checkout.process');
    Route::get('gym/watch/{video}/manifest', [GymWatchController::class, 'manifest'])->name('gym.watch.manifest');
    Route::post('gym/watch/{video}/progress', [GymWatchController::class, 'updateProgress'])->name('api.gym.watch.progress');
    Route::get('gym/photos', [GymPhotoController::class, 'index'])->name('api.gym.photos.index');
    Route::post('gym/photos', [GymPhotoController::class, 'store'])->name('api.gym.photos.store');
    Route::get('gym/onboarding', [ApiGymOnboardingController::class, 'show'])->name('api.gym.onboarding.show');
    Route::post('gym/onboarding', [ApiGymOnboardingController::class, 'submit'])->name('api.gym.onboarding.submit');
});
