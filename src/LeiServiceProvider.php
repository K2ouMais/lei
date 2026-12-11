<?php

declare(strict_types=1);

namespace K2ouMais\Lei;

use Illuminate\Support\ServiceProvider;

final class LeiServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/lei.php', 'lei');

        $this->app->singleton(Lei::class);
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/lei.php' => config_path('lei.php'),
            ], 'lei-config');
        }
    }
}
