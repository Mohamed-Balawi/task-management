<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ActiveUserMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
public function handle(Request $request, Closure $next): Response
{
    $user = Auth::user();

    if ($user && ($user->status ?? 'active') !== 'active') {
        Auth::logout();

        return redirect('/')
            ->with('error', 'Your account is inactive');
    }

    return $next($request);
}
}
