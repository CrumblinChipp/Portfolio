<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthCheck
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user_id exists in session
        if (!$request->session()->has('user_id')) {
            return redirect('/login')->with('error', 'Please log in first.');
        }

        return $next($request);
    }
}
