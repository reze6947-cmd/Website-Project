<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfNotLoggedIn
{
    public function handle(Request $request, Closure $next, $guard = null)
    {
        $guard = $guard ?? 'web';

        if (!Auth::guard($guard)->check()) {
            $routeName = match ($guard) {
                'hr' => 'admin.login',
                'teacher' => 'teacher.login',
                'student' => 'home',
                default => 'login',
            };

            return redirect()->route($routeName)->with('error', 'Please log in to continue.');
        }

        return $next($request);
    }
}