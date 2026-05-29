<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Services\JwtService;
use Closure;
use Firebase\JWT\ExpiredException;
use Firebase\JWT\SignatureInvalidException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class JwtAuthenticate
{
    public function __construct(private readonly JwtService $jwtService)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (! $token) {
            return $this->unauthorized('Authorization token missing.');
        }

        try {
            $payload = $this->jwtService->decodeToken($token);
            $userId = isset($payload->sub) ? (int) $payload->sub : null;
        } catch (ExpiredException) {
            return $this->unauthorized('Token has expired.');
        } catch (SignatureInvalidException) {
            return $this->unauthorized('Token signature is invalid.');
        } catch (Throwable) {
            return $this->unauthorized('Invalid token.');
        }

        $user = $userId ? User::query()->find($userId) : null;

        if (! $user) {
            return $this->unauthorized('User not found for this token.');
        }

        $request->setUserResolver(static fn () => $user);

        return $next($request);
    }

    private function unauthorized(string $message): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
        ], 401);
    }
}
