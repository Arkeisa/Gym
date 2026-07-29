<?php

namespace App\Providers;

use App\Http\Controllers\GymCheckoutController;
use App\Services\PaymentGateways\FakePaymentGateway;
use App\Services\PaymentGateways\TestPaymentGateway;
use App\Services\PaymentGateways\ZarinpalPaymentGateway;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        view()->composer('*', function ($view) {
            $adminCount = 0;
            if (Auth::check() && Auth::user()->role === 'admin') {
                $adminCount = Auth::user()
                    ->unreadNotifications()
                    ->where('type', \App\Notifications\NewOrderNotification::class)
                    ->count();
            }
            $view->with('adminUnreadCount', $adminCount);
        });

        $this->app->resolving(GymCheckoutController::class, function ($controller) {
            $controller->addGateway('fake', new FakePaymentGateway);
            $controller->addGateway('test', new TestPaymentGateway);
            $controller->addGateway('zarinpal', new ZarinpalPaymentGateway);
        });
    }
}
