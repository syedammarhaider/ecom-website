<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class vendorMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if vendor is authenticated via guard or session
        if (auth()->guard('vendor')->check() || session('vendorlogin')) {
            return $next($request);
        } else {
            abort(403, 'Unauthorized action.');
        }
    }
}
