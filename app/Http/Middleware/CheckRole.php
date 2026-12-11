<?php

namespace App\Http\Middleware;

use Closure;

class CheckRole
{
    /**
     * Usage: ->middleware('role:admin,accountant')
     */
    public function handle($request, Closure $next, ...$roles)
    {
        abort_unless($request->user() && $request->user()->hasRole(...$roles), 403);

        return $next($request);
    }
}
