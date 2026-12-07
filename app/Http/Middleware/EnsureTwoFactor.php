<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTwoFactor
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! config('security.two_factor_enforced') || ! $user || ! $user->requiresTwoFactor()) {
            return $next($request);
        }

        if (! $user->hasTwoFactorEnabled()) {
            return redirect()->route('two-factor.setup')
                ->with('error', 'Set up two-factor sign-in to continue.');
        }

        if (! $request->session()->get('two_factor_passed', false)) {
            return redirect()->route('two-factor.challenge');
        }

        return $next($request);
    }
}
