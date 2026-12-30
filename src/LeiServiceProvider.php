<?php

declare(strict_types=1);

namespace K2ouMais\Lei;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;
use K2ouMais\Lei\Rules\LeiRule;

final class LeiServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/lei.php', 'lei');

        $this->app->singleton(Lei::class);
    }

    public function boot(): void
    {
        Validator::extend('lei', function (string $attribute, mixed $value): bool {
            return is_string($value) && app(Lei::class)->validate($value);
        }, LeiRule::MESSAGE);

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/lei.php' => config_path('lei.php'),
            ], 'lei-config');
        }
    }
}
