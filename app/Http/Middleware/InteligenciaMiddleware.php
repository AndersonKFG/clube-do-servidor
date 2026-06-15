<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InteligenciaMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('inteligencia_auth_time') && (!auth()->check() || !auth()->user()->is_superuser)) {
            abort(403, 'Acesso restrito a SuperUsers.');
        }

        return $next($request);
    }
}
