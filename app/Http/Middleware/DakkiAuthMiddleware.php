<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class DakkiAuthMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!session('dakki_auth')) {
            return redirect()->route('login');
        }
        return $next($request);
    }
}