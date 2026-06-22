<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check if the user is logged in AND their role is exactly 'admin'
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request);
        }
        // If they are not an admin
        return redirect('/login')->withErrors(['username' => 'Access Denied: You do not have admin privileges.']);
    }
}
