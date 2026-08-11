<?php

namespace App\Http\Middleware\Middlewares;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class determineRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $user = auth()->user();
            if ($user->role == 'admin') {
                $request->attributes->set('role', 'admin');
            } elseif ($user->role == 'sub_admin') {
                $request->attributes->set('role', 'sub_admin');
            } elseif ($user->role == 'client') {
                $request->attributes->set('role', 'client');
            }
        }
        return $next($request);
    }
}
