<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Services\JwtService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class JwtMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();
        $payload = $token ? app(JwtService::class)->decode($token) : null;

        if (! $payload) {
            return response()->json(['message' => 'Token ausente, invalido ou expirado.'], 401);
        }

        $user = User::find($payload['sub']);
        if (! $user) {
            return response()->json(['message' => 'Usuario do token nao encontrado.'], 401);
        }

        auth()->setUser($user);
        $request->attributes->set('jwt_payload', $payload);

        return $next($request);
    }
}
