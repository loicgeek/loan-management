<?php


namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminOrHR
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || (!auth()->user()->isAdmin() && !auth()->user()->isHR())) {
            abort(403);
        }

        return $next($request);
    }
}

