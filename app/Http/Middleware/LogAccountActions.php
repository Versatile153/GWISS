<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Records every successful write request (POST/PUT/PATCH/DELETE) against the account that made it.
 * Works for the super admin and for the default (web) guard, so it also covers students, staff,
 * admins and parents when added to their portal route groups. It stores the route, path, IP and
 * browser only, never the submitted form data, so passwords are never logged.
 */
class LogAccountActions
{
    public function handle(Request $request, Closure $next): Response
    {
        // Resolve before the request runs so logout is still attributed to the right person.
        $actor = Auth::guard('super_admin')->user() ?? Auth::user();

        $response = $next($request);

        if ($actor && ! $request->isMethodSafe() && $response->getStatusCode() < 400) {
            $route = $request->route()?->getName();

            activity('requests')
                ->causedBy($actor)
                ->event('request')
                ->withProperties([
                    'method'     => $request->method(),
                    'path'       => '/' . ltrim($request->path(), '/'),
                    'route'      => $route,
                    'ip'         => $request->ip(),
                    'user_agent' => substr((string) $request->userAgent(), 0, 255),
                ])
                ->log($route ?? $request->method() . ' ' . $request->path());
        }

        return $response;
    }
}