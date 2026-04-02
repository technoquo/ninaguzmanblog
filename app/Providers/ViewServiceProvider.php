<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer(['layouts.app', 'components.*'], function ($view) {
            $view->with('siteSettings', SiteSetting::pluck('value', 'key'));
        });
    }
}
