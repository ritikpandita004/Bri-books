<?php

namespace App\Services;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtService
{
    public function generateToken(array $payload): string
    {
        $issuedAt = time();
        $ttlSeconds = (int) env('JWT_TTL', 3600);

        $claims = array_merge($payload, [
            'iat' => $issuedAt,
            'exp' => $issuedAt + $ttlSeconds,
        ]);

        return JWT::encode($claims, $this->jwtSecret(), 'HS256');
    }

    public function decodeToken(string $token): object
    {
        return JWT::decode($token, new Key($this->jwtSecret(), 'HS256'));
    }

    private function jwtSecret(): string
    {
        return (string) env('JWT_SECRET', config('app.key'));
    }
}
