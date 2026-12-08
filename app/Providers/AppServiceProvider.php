<?php

namespace App\Providers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Http::macro('api', function () {
            return Http::withHeaders([
                'Accept' => 'application/json',
                'x-client-id' => config('services.api.client_id'),
                'x-api-key' => config('services.api.key'),
            ])->baseUrl(config('services.api.base_uri'));
        });
    }
}
