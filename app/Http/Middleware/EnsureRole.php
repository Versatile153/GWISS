<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Usage in routes:
     *   ->middleware('role:admin')
     *   ->middleware('role:admin,staff')   // allow both
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! Auth::check()) {
            return redirect()->route('portal')->with('status', 'Please sign in first.');
        }

        $userRole = Auth::user()->role?->name;

        if (! in_array($userRole, $roles, true)) {
            // Don't hard-fail — send them to their own dashboard
            $fallback = Auth::user()->getDashboardRoute();

            return $fallback
                ? redirect()->route($fallback)->with('status', 'You were redirected to your dashboard.')
                : abort(403, 'You do not have permission to access this area.');
        }

        return $next($request);
    }
}