<?php

namespace App\Http\Middleware;

use App\Services\AuthTokenService;
use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApiToken
{
    use ApiResponse;

    public function __construct(private readonly AuthTokenService $tokens)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $bearer = $request->bearerToken();

        if (! $bearer) {
            return $this->error('Unauthenticated', 401);
        }

        $token = $this->tokens->findActiveByAccessToken($bearer);

        if (! $token || ! $token->user) {
            return $this->error('Invalid or expired access token', 401);
        }

        if ((int) $token->user->login_type !== 0 || (int) $token->user->status !== 1) {
            return $this->error('Account is not eligible', 403);
        }

        auth()->setUser($token->user);
        $request->attributes->set('api_token', $token);
        $request->setUserResolver(static fn () => $token->user);

        return $next($request);
    }
}
