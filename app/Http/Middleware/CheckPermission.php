<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user      = auth()->user();
        $routeName = $request->route()?->getName();

        // Rutas que siempre son accesibles para cualquier autenticado
        $publicRoutes = ['dashboard', 'logout', 'home'];

        if (in_array($routeName, $publicRoutes)) {
            return $next($request);
        }

        // Verificar acceso
        if (!$user->canAccess($routeName)) {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }

        return $next($request);
    }
}