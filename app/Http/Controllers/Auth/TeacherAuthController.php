<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Teacher;

class TeacherAuthController extends Controller
{
    public function showLoginForm()
    {
        // CRITICAL: Force logout HR/admin if somehow logged in
        if (Auth::guard('hr')->check()) {
            Auth::guard('hr')->logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();
        }

        if (Auth::guard('teacher')->check()) {
            return redirect()->route('teacher.dashboard');
        }

        $response = view('auth.teacher-login');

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

        $teacher = Teacher::where('email', $credentials['email'])->first();

        if (!$teacher) {
            return back()->withErrors([
                'email' => 'Invalid login credentials.',
            ])->onlyInput('email');
        }

        // NEW: Block login if teacher is archived
        if ($teacher->archived_at !== null) {
            return back()->withErrors([
                'email' => 'This account has been suspended. Please contact the administrator.',
            ])->onlyInput('email');
        }

        $inputPassword = $request->password;
        $storedPassword = $teacher->password;

        // 1. Plain-text legacy password
        if ($inputPassword === $storedPassword) {
            // Upgrade to bcrypt
            $teacher->password = Hash::make($inputPassword);
            $teacher->save();

            $this->loginUser($teacher, $request);

            return redirect()->route('teacher.dashboard')
                ->with('success', 'Welcome back! Your password has been secured.');
        }

        // 2. Bcrypt password
        if (str_starts_with($storedPassword, '$2y$') && Hash::check($inputPassword, $storedPassword)) {
            $this->loginUser($teacher, $request);

            return redirect()->route('teacher.dashboard')
                ->with('success', 'Welcome back!');
        }

        // Invalid credentials
        return back()->withErrors([
            'email' => 'Invalid login credentials.',
        ])->onlyInput('email');
    }

    /**
     * Shared login logic to avoid duplication
     */
    private function loginUser($teacher, Request $request)
    {
        // Extra safety: ensure no HR session is active
        if (Auth::guard('hr')->check()) {
            Auth::guard('hr')->logout();
        }

        Auth::guard('teacher')->login($teacher);
        $request->session()->regenerate();
    }

    public function logout(Request $request)
    {
        Auth::guard('teacher')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('teacher.login')
            ->with('success', 'You have been logged out successfully.')
            ->withScript("localStorage.setItem('logout_event', Date.now());");
    }
}