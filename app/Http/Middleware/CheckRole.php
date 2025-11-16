<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        
        // Convert role strings to integers for comparison
        $roleLevels = array_map('intval', $roles);
        
        if (!in_array($user->role_level, $roleLevels)) {
            abort(403, 'Unauthorized access');
        }

        return $next($request);
    }
}

