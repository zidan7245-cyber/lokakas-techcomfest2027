<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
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

        $user = $request->user();

        // Admin diarahkan ke dashboard, customer kembali ke katalog.
        if ($user->isAdmin()) {
            return redirect()->intended($user->homeRoute());
        }

        // Customer hanya boleh diarahkan ke URL tujuan yang bukan area admin.
        $intended = $request->session()->pull('url.intended');
        $intendedPath = $intended ? '/'.ltrim((string) parse_url($intended, PHP_URL_PATH), '/') : null;

        if ($intendedPath && ! preg_match('#^/(dashboard|admin|profile)(/|$)#', $intendedPath)) {
            return redirect($intended);
        }

        return redirect($user->homeRoute());
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
