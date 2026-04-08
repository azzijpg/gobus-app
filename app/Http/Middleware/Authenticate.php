<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        if ($request->expectsJson()) {
            return null;
        }

        // If the route contains 'passenger', redirect to passenger login
        if ($request->routeIs('passenger.*')) {
            return route('passenger.login');
        }

        // If the route contains 'conductor', redirect to conductor login
        if ($request->routeIs('conductor.*')) {
            return route('conductor.login');
        }

        // Default fallback to role selection
        return route('role.select');
    }
}
