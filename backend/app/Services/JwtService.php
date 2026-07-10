<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Carbon;

class JwtService
{
    public function issue(User $user): array
    {
        $issuedAt = Carbon::now();
        $expiresAt = $issuedAt->copy()->addMinutes((int) env('JWT_TTL_MINUTES', 120));

        $payload = [
            'iss' => config('app.url'),
            'sub' => (string) $user->id,
            'preferred_username' => $user->email,
            'iat' => $issuedAt->timestamp,
            'exp' => $expiresAt->timestamp,
        ];

        return [
            'token' => $this->encode($payload),
            'token_type' => 'Bearer',
            'expires_at' => $expiresAt->toIso8601String(),
            'preferred_username' => $user->email,
        ];
    }

    public function decode(string $token): ?array
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return null;
        }

        [$header, $payload, $signature] = $parts;
        $expected = $this->sign($header.'.'.$payload);
        if (! hash_equals($expected, $signature)) {
            return null;
        }

        $data = json_decode($this->base64UrlDecode($payload), true);
        if (! is_array($data) || ($data['exp'] ?? 0) < time()) {
            return null;
        }

        return $data;
    }

    private function encode(array $payload): string
    {
        $header = $this->base64UrlEncode(json_encode(['typ' => 'JWT', 'alg' => 'HS256'], JSON_THROW_ON_ERROR));
        $body = $this->base64UrlEncode(json_encode($payload, JSON_THROW_ON_ERROR));

        return $header.'.'.$body.'.'.$this->sign($header.'.'.$body);
    }

    private function sign(string $value): string
    {
        return $this->base64UrlEncode(hash_hmac('sha256', $value, env('JWT_SECRET', config('app.key')), true));
    }

    private function base64UrlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    private function base64UrlDecode(string $value): string
    {
        return base64_decode(strtr($value, '-_', '+/'));
    }
}
