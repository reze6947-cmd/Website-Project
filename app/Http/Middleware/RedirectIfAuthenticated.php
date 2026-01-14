<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, $guard = null)
    {
        if ($guard === 'hr' && Auth::guard('hr')->check()) {
            $user = Auth::guard('hr')->user();
            
            if ($user->isAccounting()) {
                return redirect()->route('accounting.index');
            } elseif ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            } else {
                return redirect()->route('admin.payments');
            }
        }

        if ($guard === 'teacher' && Auth::guard('teacher')->check()) {
            return redirect()->route('teacher.dashboard');
        }

        if ($guard === 'web' && Auth::guard('web')->check()) {
            return redirect()->route('student.dashboard');
        }

        return $next($request);
    }
}