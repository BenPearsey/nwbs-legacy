<?php

//namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

//class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        // Log the user's role for debugging
        Log::info('User role: ' . Auth::user()->role);
        Log::info('Required role: ' . $role);

        // If the user's role doesn't match the required role, abort the request
        if (Auth::check() && Auth::user()->role !== $role) {
            Log::warning('Role mismatch: ' . Auth::user()->role);
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
//}

