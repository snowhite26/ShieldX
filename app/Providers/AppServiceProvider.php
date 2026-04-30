<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        View::composer('components.header.notification-dropdown', function ($view) {
            if (auth()->check()) {
                $user = auth()->user();
                $headerNotifications = $user->notifications()->latest()->take(8)->get();
                $unreadCount         = $user->notifications()->whereNull('read_at')->count();
            } else {
                $headerNotifications = collect();
                $unreadCount         = 0;
            }
            $view->with(compact('headerNotifications', 'unreadCount'));
        });
    }
}
