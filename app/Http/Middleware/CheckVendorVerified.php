<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckVendorVerified
{
    /**
     * Handle an incoming request.
     * Allow only verified vendors to perform posting actions.
     * Redirect unverified vendors to dashboard with error.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Allow GET requests and specific routes without verification
        if ($request->method() === 'GET') {
            return $next($request);
        }

        $user = auth()->guard('vendor')->user();
        
        // If vendor is verified or not logged in, continue
        if (!$user || $user->is_verified) {
            return $next($request);
        }

        // If vendor is not verified and trying to perform write operations
        return redirect('/vendor')->with('error', 'Your account is not verified yet. You cannot perform this action.');
    }
}
