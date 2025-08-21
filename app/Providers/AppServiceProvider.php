<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View; // Import the View facade
use Illuminate\Support\Facades\Auth; // Import the Auth facade
use App\Models\Notification; // Import the Notification model

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

public function boot()
{
    View::composer('*', function ($view) {
        if (Auth::check()) {
            $notifications = \App\Helpers\NotificationHelper::getNotifications();
            $view->with('notifications', $notifications);
        }
    });
}
}
