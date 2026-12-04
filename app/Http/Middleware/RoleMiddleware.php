<?php

namespace App\Http\Middleware;
use Illuminate\Support\Facades\Auth;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // if (!Auth::check() || !Auth::user()->hasRole($roles)) {
        //     abort(403, 'Unauthorized.');
        // }
        // return $next($request);

        if (!auth()->check()) {
            abort(403, 'Not authenticated.');
        }

        $userRole = strtolower(auth()->user()->role ?? '');
        $allowed  = array_map('strtolower', $roles);

        if (!in_array($userRole, $allowed, true)) {
            abort(403, "Access denied. Your role: '{$userRole}'. Required: " . implode(' or ', $allowed));
        }

        return $next($request);
    
    }
}
