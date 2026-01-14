<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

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
        // Allow controllers to inject JavaScript on redirect (for multi-tab logout sync)
        Redirect::macro('withScript', function ($script) {
            return $this->with('__script', $script);
        });

        // Optional: default guard preference (kept for consistency)
        Auth::shouldUse('hr');
        if (request()->is('teacher*')) {
            Auth::shouldUse('teacher');
        }
    }
}