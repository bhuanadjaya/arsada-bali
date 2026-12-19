<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** Only admin & editor accounts may use the admin panel (scraper accounts are API-only). */
class EnsureUserCanAccessPanel
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->canAccessPanel()) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')
                ->withErrors(['email' => 'Akun ini tidak memiliki akses ke panel admin.']);
        }

        return $next($request);
    }
}
