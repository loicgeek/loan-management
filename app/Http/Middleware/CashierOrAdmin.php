<?php
// app/Http/Middleware/CashierOrAdmin.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CashierOrAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (
            !auth()->check() ||
            (!auth()->user()->isCashier() && !auth()->user()->isAdmin())
        ) {
            abort(403);
        }

        return $next($request);
    }
}

