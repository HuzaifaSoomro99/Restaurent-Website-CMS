<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Helpers\SettingHelper;
use App\Models\Announcement;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Share website settings globally across all views
        View::share('settings', SettingHelper::get());

        // Load active announcement globally for announcement partial
        View::composer('partials.announcement', function ($view) {

            $announcement = Announcement::where('is_active', true)
                ->where(function ($query) {
                    $query->whereNull('start_date')
                        ->orWhere('start_date', '<=', now());
                })
                ->where(function ($query) {
                    $query->whereNull('end_date')
                        ->orWhere('end_date', '>=', now());
                })
                ->latest()
                ->first();

            $view->with('announcement', $announcement);
        });
    }
}
