<?php

namespace App\Providers;

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\ServiceProvider;

class BroadcastServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $pusher = config('broadcasting.connections.pusher');
        if (config('broadcasting.default') === 'pusher'
            && (blank($pusher['key']) || blank($pusher['secret']) || blank($pusher['app_id']))) {
            return;
        }

        Broadcast::routes();

        require base_path('routes/channels.php');
    }
}
