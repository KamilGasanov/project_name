<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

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
        if (config('app.force_https')) {
            URL::forceScheme('https');
        }

        $this->loadViewsFrom(base_path('labs/3_main/views'), 'lab3');
        $this->loadViewsFrom(base_path('labs/4_preview/views'), 'lab4');
        $this->loadViewsFrom(base_path('labs/5_reg/resources/views'), 'lab5');
        $this->loadViewsFrom(base_path('labs/6_articles/views'), 'lab6');
        $this->loadViewsFrom(base_path('labs/7_crud/views'), 'lab7');
        $this->loadViewsFrom(base_path('labs/8_hw3/views'), 'lab8');
        $this->loadViewsFrom(base_path('labs/9_app_reg/views'), 'lab9');
        $this->loadViewsFrom(base_path('labs/10_roles/views'), 'lab10');
        $this->loadViewsFrom(base_path('labs/12_email/views'), 'lab12');
        $this->loadViewsFrom(base_path('labs/13_moderation/views'), 'lab13');
        $this->loadViewsFrom(base_path('labs/14_mass_1/views'), 'lab14');
        $this->loadViewsFrom(base_path('labs/15_mass_2/views'), 'lab15');
        $this->loadViewsFrom(base_path('labs/16_notification/views'), 'lab16');
        $this->loadViewsFrom(base_path('labs/17_cache/views'), 'lab17');
        $this->loadViewsFrom(base_path('labs/18_planning/views'), 'lab18');
        $this->loadMigrationsFrom(base_path('labs/6_articles/migrations'));
        $this->loadMigrationsFrom(base_path('labs/8_hw3/migrations'));
        $this->loadMigrationsFrom(base_path('labs/10_roles/migrations'));
        $this->loadMigrationsFrom(base_path('labs/11_hw4/migrations'));
        $this->loadMigrationsFrom(base_path('labs/13_moderation/migrations'));
        $this->loadMigrationsFrom(base_path('labs/14_mass_1/migrations'));
        $this->loadMigrationsFrom(base_path('labs/16_notification/migrations'));
        $this->loadMigrationsFrom(base_path('labs/17_cache/migrations'));
        $this->loadMigrationsFrom(base_path('labs/18_planning/migrations'));
    }
}
