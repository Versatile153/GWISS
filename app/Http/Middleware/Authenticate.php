<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Route guests to the correct login page based on where they were headed.
     * Never returns "/home" — that path no longer exists.
     */
    protected function redirectTo(Request $request): ?string
    {
        // API / JSON requests: let the framework return 401
        if ($request->expectsJson()) {
            return null;
        }

        // Role-scoped routes → role-scoped login
        if ($request->routeIs('admin.*')) {
            return route('portal');
        }

        if ($request->routeIs('staff.*')) {
            return route('portal');
        }

        if ($request->routeIs('parent.*')) {
            return route('portal');
        }

        if ($request->routeIs('student.*')) {
            return route('portal');
        }

        // Default — the unified portal handles all four roles
        return route('portal');
    }
}