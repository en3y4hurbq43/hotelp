<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * PASO 12 - Codificacion segura: "Restriccion de modulos segun rol".
 *
 * Se usa asi en las rutas:  ->middleware('rol:gerente')
 * Si el usuario autenticado no tiene ese rol, responde 403 y nunca
 * llega al controlador. La restriccion vive en el servidor, no en Vue,
 * porque el frontend se puede manipular desde el navegador.
 */
class RolMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $usuario = $request->user();

        if (!$usuario || !in_array($usuario->rol, $roles, true)) {
            return response()->json([
                'message' => 'No tienes permiso para acceder a este modulo.',
            ], 403);
        }

        return $next($request);
    }
}
