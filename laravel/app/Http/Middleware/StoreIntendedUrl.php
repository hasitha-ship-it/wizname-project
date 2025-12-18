<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StoreIntendedUrl
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // If user is not authenticated and trying to access a protected route
        if (!Auth::check()) {
            // Store the full URL (including query parameters) in session
            session()->put('redirect_after_login', $request->fullUrl());
        }

        return $next($request);
    }
}
