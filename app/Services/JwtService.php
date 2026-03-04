<?php

namespace App\Services;

use App\Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Support\Facades\Hash;

class JwtService
{
    /**
     * Genera un token JWT para el usuario.
     */
    public static function generarToken(User $user): string
    {
        $payload = [
            'sub' => $user->id,
            'role' => $user->role,
            'iat' => time(),
            'exp' => time() + (60 * 60), // 1 hora
        ];

        return JWT::encode($payload, self::getSecret(), 'HS256');
    }

    /**
     * Valida el token y devuelve el usuario o null.
     */
    public static function validarToken(string $token): ?User
    {
        try {
            $decoded = JWT::decode($token, new Key(self::getSecret(), 'HS256'));
            return User::find($decoded->sub);
        } catch (\Exception $e) {
            return null;
        }
    }

    private static function getSecret(): string
    {
        return config('app.key'); // Usa APP_KEY de .env
    }
}
