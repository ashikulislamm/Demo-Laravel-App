<?php

namespace App\Actions;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Logs the current user out.
 *
 * Used as an invokable route action: POST /logout (auth middleware, CSRF-protected).
 * Both Logout buttons — navbar and profile card — post to this route.
 */
class Logout
{
    public function __invoke(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();   // also forgets the "remember me" cookie

        $request->session()->invalidate();      // drop all session data
        $request->session()->regenerateToken(); // new CSRF token

        return redirect()->route('login')->with('status', 'You have been logged out.');
    }
}
