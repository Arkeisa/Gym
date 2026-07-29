<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminPackageController;
use App\Http\Controllers\Admin\AdminVideoController;
use App\Http\Controllers\Admin\VideoUploadController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminTagController;
use App\Http\Controllers\Admin\AdminSubscriptionController;
use App\Http\Controllers\Admin\AdminManualAccessController;
use App\Http\Controllers\Admin\AdminFormController;
use App\Http\Controllers\Admin\AdminPhotoController;
use App\Http\Controllers\Admin\AdminAchievementController;
use App\Http\Controllers\Admin\AdminThemeController;
use App\Http\Controllers\Admin\AdminAuditLogController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\AdminNotificationController;

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('packages', AdminPackageController::class)->except(['show']);
    Route::patch('packages/{package}/toggle-featured', [AdminPackageController::class, 'toggleFeatured'])->name('packages.toggleFeatured');
    Route::patch('packages/{package}/toggle-active', [AdminPackageController::class, 'toggleActive'])->name('packages.toggleActive');

    Route::resource('videos', AdminVideoController::class);
    Route::patch('videos/{video}/toggle-published', [AdminVideoController::class, 'togglePublished'])->name('videos.togglePublished');
    Route::post('videos/{video}/process', [AdminVideoController::class, 'triggerProcessing'])->name('videos.process');
    Route::post('videos/{video}/retry-processing', [AdminVideoController::class, 'retryProcessing'])->name('videos.retryProcessing');

    Route::prefix('videos/upload')->name('videos.upload.')->group(function () {
        Route::post('session', [VideoUploadController::class, 'startSession'])->name('start');
        Route::post('{session}/chunk', [VideoUploadController::class, 'uploadChunk'])->name('chunk');
        Route::get('{session}/status', [VideoUploadController::class, 'sessionStatus'])->name('status');
        Route::post('{session}/complete', [VideoUploadController::class, 'completeSession'])->name('complete');
        Route::delete('{session}', [VideoUploadController::class, 'cancelSession'])->name('cancel');
    });

    Route::resource('categories', AdminCategoryController::class);
    Route::post('categories/reorder', [AdminCategoryController::class, 'reorder'])->name('categories.reorder');

    Route::resource('tags', AdminTagController::class);

    Route::get('subscriptions', [AdminSubscriptionController::class, 'index'])->name('subscriptions.index');
    Route::get('subscriptions/{subscription}', [AdminSubscriptionController::class, 'show'])->name('subscriptions.show');
    Route::post('subscriptions/{subscription}/activate', [AdminSubscriptionController::class, 'activate'])->name('subscriptions.activate');
    Route::post('subscriptions/{subscription}/pause', [AdminSubscriptionController::class, 'pause'])->name('subscriptions.pause');
    Route::post('subscriptions/{subscription}/resume', [AdminSubscriptionController::class, 'resume'])->name('subscriptions.resume');
    Route::post('subscriptions/{subscription}/cancel', [AdminSubscriptionController::class, 'cancel'])->name('subscriptions.cancel');
    Route::post('subscriptions/{subscription}/extend', [AdminSubscriptionController::class, 'extend'])->name('subscriptions.extend');

    Route::get('manual-access', [AdminManualAccessController::class, 'index'])->name('manualAccess.index');
    Route::post('manual-access', [AdminManualAccessController::class, 'store'])->name('manualAccess.store');
    Route::delete('manual-access/{grant}', [AdminManualAccessController::class, 'destroy'])->name('manualAccess.destroy');
    Route::get('manual-access/history/{user}', [AdminManualAccessController::class, 'history'])->name('manualAccess.history');

    Route::resource('forms', AdminFormController::class)->except(['show']);
    Route::get('forms/{form}', [AdminFormController::class, 'show'])->name('forms.show');
    Route::get('forms/{form}/fields', [AdminFormController::class, 'manageFields'])->name('forms.fields');
    Route::post('forms/{form}/fields', [AdminFormController::class, 'storeFields'])->name('forms.storeFields');
    Route::post('forms/{form}/publish', [AdminFormController::class, 'publishVersion'])->name('forms.publish');
    Route::get('forms/{form}/submissions', [AdminFormController::class, 'submissions'])->name('forms.submissions');

    Route::get('photos', [AdminPhotoController::class, 'index'])->name('photos.index');
    Route::get('photos/{photo}', [AdminPhotoController::class, 'show'])->name('photos.show');
    Route::post('photos/{photo}/review', [AdminPhotoController::class, 'review'])->name('photos.review');

    Route::resource('achievements', AdminAchievementController::class);
    Route::post('achievements/{achievement}/tasks', [AdminAchievementController::class, 'storeTask'])->name('achievements.storeTask');
    Route::put('achievements/{achievement}/tasks/{task}', [AdminAchievementController::class, 'updateTask'])->name('achievements.updateTask');
    Route::delete('achievements/{achievement}/tasks/{task}', [AdminAchievementController::class, 'destroyTask'])->name('achievements.destroyTask');

    Route::get('theme', [AdminThemeController::class, 'show'])->name('theme.show');
    Route::put('theme', [AdminThemeController::class, 'update'])->name('theme.update');
    Route::post('theme/clear-cache', [AdminThemeController::class, 'clearCache'])->name('theme.clearCache');

    Route::get('audit-logs', [AdminAuditLogController::class, 'index'])->name('auditLogs.index');
    Route::get('audit-logs/{auditLog}', [AdminAuditLogController::class, 'show'])->name('auditLogs.show');

    Route::get('reports/revenue', [AdminReportController::class, 'revenue'])->name('reports.revenue');
    Route::get('reports/membership', [AdminReportController::class, 'membership'])->name('reports.membership');
    Route::get('reports/video-views', [AdminReportController::class, 'videoViews'])->name('reports.videoViews');
    Route::get('reports/achievements', [AdminReportController::class, 'achievements'])->name('reports.achievements');

    Route::get('notifications', [AdminNotificationController::class, 'index'])->name('notifications.index');
    Route::get('notifications/unread-count', [AdminNotificationController::class, 'unreadCount'])->name('notifications.unreadCount');
    Route::post('notifications/{id}/mark-read', [AdminNotificationController::class, 'markRead'])->name('notifications.markRead');
    Route::post('notifications/mark-all-read', [AdminNotificationController::class, 'markAllRead'])->name('notifications.markAllRead');
});
