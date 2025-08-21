<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
   public function handle(Request $request, Closure $next, $role)
{
    dd('Role middleware reached:', $role, Auth::user()->role); // Debug here
    if (Auth::check() && Auth::user()->role === $role) {
        return $next($request);
    }

    return redirect('/');
}
