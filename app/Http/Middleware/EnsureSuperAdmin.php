<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

/**
 * Signs out any account the super admin has suspended, on its very next request.
 * Add it to the student, staff, admin and parent portal route groups.
 */
class EnsureAccountActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if ($user && ($user->status ?? 'active') === 'suspended') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect(Route::has('login') ? route('login') : '/')
                ->withErrors(['email' => 'This account has been suspended. Please contact the school administrator.']);
        }

        return $next($request);
    }
}