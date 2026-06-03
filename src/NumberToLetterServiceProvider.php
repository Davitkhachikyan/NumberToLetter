<?php

namespace DavidKhachikyan\NumberToLetter;

use Illuminate\Support\ServiceProvider;

class NumberToLetterServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/number-to-letter.php', 'number-to-letter');

        $this->app->singleton('number-to-letter', fn () => new NumberToLetterManager);
        $this->app->alias('number-to-letter', NumberToLetterManager::class);
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/number-to-letter.php' => config_path('number-to-letter.php'),
            ], 'number-to-letter-config');
        }
    }
}
