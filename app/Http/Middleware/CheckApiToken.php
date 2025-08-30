<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class CheckApiToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if access_token is present in the session
        if (!Session::has('access_token')) {
            return redirect('/login')->withErrors(['errorAccess' => 'You must be logged in.']);
        }

        // Optionally: Validate the token with the external API
        // $token = Session::get('access_token');
        // Make API call to validate token if needed

        return $next($request);
    }
}
