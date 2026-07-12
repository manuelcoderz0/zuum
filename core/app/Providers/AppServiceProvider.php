<?php

namespace App\Providers;

use App\Constants\Status;
use App\Lib\Searchable;
use App\Models\AdminNotification;
use App\Models\Frontend;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;
use Inertia\Inertia;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        Builder::mixin(new Searchable);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Inertia::share([
            'lang' => function () { return session('lang', 'en'); },
            'translations' => function () { $lang = session('lang', 'en');
                $path = resource_path("lang/{$lang}.json");
                return file_exists($path) ? json_decode(file_get_contents($path), true) : [];
            },
            'admin_notifications' => function () {
                if (Auth::guard('admin')->check()) {
                    return AdminNotification::where('is_read', Status::NO)->with('user')->orderBy('id', 'desc')->take(10)->get();
                }
                return [];
            },
            'admin_notification_count' => function () {
                if (Auth::guard('admin')->check()) {
                    return AdminNotification::where('is_read', Status::NO)->count();
                }
                return 0;
            },
        ]);

        view()->composer('partials.seo', function ($view) {
            $seo = Frontend::where('data_keys', 'seo.data')->first();
            $view->with([
                'seo' => $seo ? $seo->data_values : $seo,
            ]);
        });

        if (gs('force_ssl')) {
            \URL::forceScheme('https');
        }
    }
}
