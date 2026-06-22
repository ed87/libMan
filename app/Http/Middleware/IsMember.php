<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsMember
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is logged in and has the member role (handling case-insensitivity just in case)
        if (auth()->check() && strtolower(auth()->user()->role) === 'member') {
            return $next($request);
        }

        // If they aren't a member, kick them back to the home router to sort them out
        return redirect('/dashboard')->with('error', 'Unauthorized access to member panel.');
    }
}