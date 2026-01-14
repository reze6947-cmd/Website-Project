<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegistrarAuthController extends Controller
{
    public function showLoginForm()
    {
        // CRITICAL: Force logout teacher if somehow logged in (prevents dual-guard state)
        if (Auth::guard('teacher')->check()) {
            Auth::guard('teacher')->logout();
            // Optional: regenerate session to fully clear teacher data
            request()->session()->invalidate();
            request()->session()->regenerateToken();
        }

        if (Auth::guard('hr')->check()) {
            return $this->redirectBasedOnRole(Auth::guard('hr')->user());
        }

        $response = view('auth.admin-login');

        return response($response)
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Sun, 02 Jan 1990 00:00:00 GMT');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::guard('hr')->attempt($credentials, $request->boolean('remember'))) {
            // Extra safety: ensure no teacher is logged in
            if (Auth::guard('teacher')->check()) {
                Auth::guard('teacher')->logout();
            }

            $request->session()->regenerate();

            $user = Auth::guard('hr')->user();
            $request->session()->put('hr_email', $user->email);

            $targetUrl = $this->redirectBasedOnRole($user)->getTargetUrl();

            return redirect($targetUrl)->with('success', 'Welcome back!');
        }

        return back()->withErrors([
            'email' => 'Invalid login credentials.',
        ])->onlyInput('email');
    }

    public function logout(Request $request){
        Auth::guard('hr')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'You have been logged out successfully.')
            ->withScript("localStorage.setItem('logout_event', Date.now());");
    }  

    protected function redirectBasedOnRole($user)
    {
        if ($user->isAccounting()) {
            return redirect()->route('accounting.index');
        }

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('admin.payments');
    }
}