<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!$request->user()) {
            return redirect()->route('login');
        }

        $userRole = $request->user()->role?->name;

        // Normalize both sides so casing never matters
        $userRole = $userRole ? strtolower(trim($userRole)) : null;
        $roles    = array_map(fn ($r) => strtolower(trim($r)), $roles);

        if (! $userRole || ! in_array($userRole, $roles, true)) {
            abort(403, 'You do not have permission to access this area.');
        }

        return $next($request);
    }
}