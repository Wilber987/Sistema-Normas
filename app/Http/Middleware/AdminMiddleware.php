<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Verificar que esté autenticado
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // ADMIN FIJO
        if (auth()->user()->email !== 'wilbert@gmail.com') {
            abort(403, 'Acceso exclusivo para el administrador');
        }

        return $next($request);
    }
}
