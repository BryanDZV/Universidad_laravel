<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Verificar autenticación y rol parametrizado
        if (!Auth::check()) {
            return redirect('/')->withErrors(['errors' => 'No Hay sesion']);
        }
        if (Auth::user()->role !== $role) {
            abort(403, 'no autorizado');
            //return redirect('/')->withErrors(['errors' => 'no tienes permisos']);
        }




        return $next($request);
    }
}
