<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Usage in routes: ->middleware('role:admin') or ->middleware('role:recruiter,admin')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // Guests go to the login page, not a 403.
        if (! $user) {
            return redirect()->guest(route('login'));
        }

        // Logged-in users who are deactivated or have the wrong role get 403.
        if (! $user->is_active || ! in_array($user->role, $roles, true)) {
            abort(403);
        }

        return $next($request);
    }
}
