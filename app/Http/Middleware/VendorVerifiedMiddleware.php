<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VendorVerifiedMiddleware
{
    /**
     * Handle an incoming request.
     * Allow only verified vendors to proceed.
     * Redirect unverified vendors to vendor dashboard with error message.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $vendor = auth()->guard('vendor')->user();

        if ($vendor && strtolower($vendor->status) !== 'verified') {
            return redirect('/vendor')->with('error', 'Your account is not verified yet. You cannot perform this action.');
        }

        return $next($request);
    }
}
