<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;
use Illuminate\Session\TokenMismatchException;

class LogoutCsrfMiddleware extends Middleware
{
    /**
     * Handle an incoming request.
     */
    public function handle($request, Closure $next)
    {
        // If this is a logout request and user is NOT authenticated → skip CSRF check
        if ($request->routeIs('admin.logout') || $request->routeIs('teacher.logout')) {
            if (!auth('hr')->check() && !auth('teacher')->check()) {
                return $next($request); // Bypass CSRF
            }
        }

        // Otherwise, do normal CSRF verification
        try {
            return parent::handle($request, $next);
        } catch (TokenMismatchException $e) {
            // If mismatch on logout and user is now guest → treat as already logged out
            if ($request->routeIs('*.logout') && !auth('hr')->check() && !auth('teacher')->check()) {
                return redirect()->route('home')->with('info', 'You have been logged out due to inactivity.');
            }

            // For all other cases, re-throw (or let Handler catch it)
            throw $e;
        }
    }

    // Keep your existing exclusions
    protected $except = [
        'keep-alive',
    ];
}