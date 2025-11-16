<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlockMemberFromInventory
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->role_level == 4) {
            // Members cannot access inventory pages
            return redirect()->route('member.dashboard')->with('error', 'You do not have access to inventory pages.');
        }

        return $next($request);
    }
}

