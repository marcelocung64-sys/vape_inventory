<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectBasedOnRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $user = auth()->user();
            
            // Redirect based on role level
            if ($user->role_level == 4) {
                // Member should go to member dashboard
                if (!$request->is('member/*') && !$request->is('logout')) {
                    return redirect()->route('member.dashboard');
                }
            } else {
                // Level 1, 2, 3 should go to inventory dashboard
                if ($request->is('member/*')) {
                    return redirect()->route('inventory.dashboard');
                }
            }
        }

        return $next($request);
    }
}

