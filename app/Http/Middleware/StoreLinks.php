<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class StoreLinks
{
    public function handle(Request $request, Closure $next)
    {
        session(['last_url' => url()->current()]);
        return $next($request);
    }
}