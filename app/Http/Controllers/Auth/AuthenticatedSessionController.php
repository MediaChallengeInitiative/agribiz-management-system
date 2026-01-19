<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // Update last login time
        $user = Auth::user();
        $user->update(['last_login' => now()]);

        // Log the login activity
        ActivityLog::create([
            'user_id' => $user->id,
            'module' => 'system',
            'action' => 'login',
            'description' => 'User logged in',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'metadata' => json_encode([
                'timestamp' => now()->toISOString(),
                'session_id' => $request->session()->getId(),
                'user_role' => $user->role?->name,
                'branch' => $user->branch?->name,
            ]),
        ]);

        // Redirect based on user role
        return $this->redirectBasedOnRole($user);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $user = Auth::user();

        // Log the logout activity
        if ($user) {
            ActivityLog::create([
                'user_id' => $user->id,
                'module' => 'system',
                'action' => 'logout',
                'description' => 'User logged out',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'metadata' => json_encode([
                    'timestamp' => now()->toISOString(),
                    'session_id' => $request->session()->getId(),
                ]),
            ]);
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }

    /**
     * Redirect user based on their role
     */
    private function redirectBasedOnRole($user): RedirectResponse
    {
        if (!$user->isActive()) {
            Auth::logout();
            return redirect()->route('login')->withErrors([
                'email' => 'Your account has been deactivated. Please contact the administrator.',
            ]);
        }

        // Redirect based on user role
        return match ($user->role?->name) {
            'super_admin', 'administrator' => redirect()->intended(route('admin.dashboard')),
            'branch_manager' => redirect()->intended(route('branch.dashboard')),
            'field_officer' => redirect()->intended(route('field.dashboard')),
            'accountant' => redirect()->intended(route('finance.dashboard')),
            default => redirect()->intended(route('dashboard')),
        };
    }
}
