<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class MasterAuthMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $authTime = session('inteligencia_auth_time');

        if (!$authTime || now()->diffInMinutes($authTime) > 30) {
            session()->forget('inteligencia_auth_time');
            return redirect()->route('inteligencia.login')
                ->with('error', 'Sessão expirada ou não autenticada. Por favor, faça login novamente.');
        }

        // Renova o tempo da sessão para que não caia se o usuário estiver usando ativamente
        session(['inteligencia_auth_time' => now()]);

        return $next($request);
    }
}
