<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Is there a logged-in user, and is that user an admin?
        if (! $request->user() || ! $request->user()->isAdmin()) {
            abort(403, 'Access denied. Admins only.');
        }

        // The user is an admin, so let the request continue.
        return $next($request);
    }
}