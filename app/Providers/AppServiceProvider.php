<?php

namespace App\Providers;

use App\Models\Notification;
use App\Models\SiteSetting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Paginator::useBootstrap();

        View::composer('*', function ($view) {
            $view->with('siteSettings', SiteSetting::values());

            if (Auth::check()) {
                $userNotifications = Notification::where('user_id', Auth::id())
                    ->latest()
                    ->take(10)
                    ->get();
                $unreadNotificationsCount = Notification::where('user_id', Auth::id())
                    ->where('isNew', 1)
                    ->count();
                $view->with('userNotifications', $userNotifications);
                $view->with('unreadNotificationsCount', $unreadNotificationsCount);
            } else {
                $view->with('userNotifications', collect());
                $view->with('unreadNotificationsCount', 0);
            }
        });
    }
}
