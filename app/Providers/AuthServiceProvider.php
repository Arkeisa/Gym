<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        \App\Models\Video::class => \App\Policies\VideoPolicy::class,
        \App\Models\Package::class => \App\Policies\PackagePolicy::class,
        \App\Models\Subscription::class => \App\Policies\SubscriptionPolicy::class,
        \App\Models\UserPhoto::class => \App\Policies\UserPhotoPolicy::class,
        \App\Models\Theme::class => \App\Policies\ThemePolicy::class,
        \App\Models\PageContent::class => \App\Policies\PageContentPolicy::class,
        \App\Models\ManualAccessGrant::class => \App\Policies\ManualAccessGrantPolicy::class,
        \App\Models\VideoCategory::class => \App\Policies\VideoCategoryPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        Gate::before(function (User $user, string $ability) {
            if ($user->hasRole('super-admin')) {
                return true;
            }
            return null;
        });
    }
}
