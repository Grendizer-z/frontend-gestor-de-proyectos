<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class CheckApiAuth
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Verificar si hay token en la sesión
        if (!Session::has('api_token')) {
            return redirect()->route('login')
                ->with('error', 'Debes iniciar sesión primero');
        }

        return $next($request);
    }
}