<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\RedirectIfNotLoggedIn;
use App\Http\Middleware\RedirectIfAuthenticated;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->validateCsrfTokens(except: [
            'keep-alive',
        ]);

        $middleware->alias([
            'redirect.if.not.logged.in' => RedirectIfNotLoggedIn::class,
            'redirect.if.auth'          => RedirectIfAuthenticated::class,
        ]);

        // Redirect unauthenticated users to correct login based on URL
        $middleware->redirectGuestsTo(function ($request) {
            if ($request->is('teacher*')) {
                return '/teacher/login';
            }

            if ($request->is('accounting*') || $request->is('admin*')) {
                return '/admin/login';
            }

            return '/admin/login';
        });
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();