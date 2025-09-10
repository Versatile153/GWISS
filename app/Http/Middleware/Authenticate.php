<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    protected function redirectTo(Request $request): ?string
    {
        if (!$request->expectsJson()) {
            if ($request->routeIs('student.*')) {
                return route('student.login.form');
            }
            return route('home'); // Adjust for default or teacher login route
        }
        return null;
    }
}