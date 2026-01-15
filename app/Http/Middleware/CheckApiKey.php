<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckApiKey
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
{
    // Definimos una clave simple para la prueba
    $apiKey = 'tu_api_key_secreta_123';

    if ($request->header('x-api-key') !== $apiKey) {
        return response()->json([
            'message' => 'No autorizado. Se requiere una API Key válida.',
            'status' => 401
        ], 401); // Código HTTP correcto (Punto 1.6)
    }

    return $next($request);
}
}
