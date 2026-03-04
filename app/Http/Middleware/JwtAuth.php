<?php

namespace App\Http\Middleware;

use App\Services\JwtService;
use Closure;
use Illuminate\Http\Request;

class JwtAuth
{
    /**
     * Valida el token JWT del header Authorization y asigna el usuario al request.
     */
    public function handle(Request $request, Closure $next)
    {
        $header = $request->header('Authorization');

        if (!$header || strpos($header, 'Bearer ') !== 0) {
            return response()->json(['mensaje' => 'Token no enviado o inválido'], 401);
        }

        $token = substr($header, 7);
        $user = JwtService::validarToken($token);

        if (!$user) {
            return response()->json(['mensaje' => 'Token inválido o expirado'], 401);
        }

        $request->setUserResolver(fn () => $user);

        return $next($request);
    }
}
