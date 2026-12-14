<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // ✅ Support role:admin|employee OR role:admin,employee
        if (count($roles) === 1) {
            $roles = preg_split('/[,\|]/', (string) $roles[0]) ?: $roles;
        }

        $roles = array_values(array_filter(array_map('trim', $roles)));

        if (empty($roles)) {
            return $next($request);
        }

        // Requires Spatie HasRoles trait on User model
        if (!auth()->user()->hasAnyRole($roles)) {
            abort(403, 'You are not authorized to access this page.');
        }

        return $next($request);
    }
}