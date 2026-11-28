<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Only allow users with the ADMIN role.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->roles === 'ADMIN') {
            return $next($request);
        }

        abort(403);
    }
}
