<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie; // added to clear remember-me cookie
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

    public function store(LoginRequest $request)
    {
        $request->authenticate();
        $request->session()->regenerate();
    
        $user = auth()->user();
    
        // if they're an admin, send to admin dashboard
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
    
        // otherwise your normal home
        return redirect()->intended(RouteServiceProvider::HOME);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Log the user out (session server-side)
        Auth::guard('web')->logout();

        // Invalidate session and regenerate CSRF token
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Ensure "remember me" persistent cookie (recaller) is removed so login won't persist
        // after browser close or next visit.
        Cookie::queue(Cookie::forget(Auth::getRecallerName()));

        return redirect('/');
    }
}
