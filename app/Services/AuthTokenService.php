<?php

namespace App\Services;

use App\Models\ApiToken;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AuthTokenService
{
    public const ACCESS_TTL_SECONDS = 900;
    public const REFRESH_TTL_SECONDS = 2592000;

    public function issue(User $user): array
    {
        $accessToken = Str::random(64);
        $refreshToken = Str::random(64);
        $now = now();

        ApiToken::create([
            'user_id' => $user->id,
            'access_token_hash' => hash('sha256', $accessToken),
            'refresh_token_hash' => hash('sha256', $refreshToken),
            'access_expires_at' => $now->copy()->addSeconds(self::ACCESS_TTL_SECONDS),
            'refresh_expires_at' => $now->copy()->addSeconds(self::REFRESH_TTL_SECONDS),
        ]);

        return [
            'token_type' => 'Bearer',
            'access_token' => $accessToken,
            'access_token_expires_in' => self::ACCESS_TTL_SECONDS,
            'refresh_token' => $refreshToken,
            'refresh_token_expires_in' => self::REFRESH_TTL_SECONDS,
        ];
    }

    public function findActiveByAccessToken(string $plainToken): ?ApiToken
    {
        $token = ApiToken::with('user')
            ->where('access_token_hash', hash('sha256', $plainToken))
            ->whereNull('revoked_at')
            ->first();

        if (! $token || $token->access_expires_at->isPast()) {
            return null;
        }

        return $token;
    }

    public function findActiveByRefreshToken(string $plainToken): ?ApiToken
    {
        $token = ApiToken::with('user')
            ->where('refresh_token_hash', hash('sha256', $plainToken))
            ->whereNull('revoked_at')
            ->first();

        if (! $token || $token->refresh_expires_at->isPast()) {
            return null;
        }

        return $token;
    }

    public function rotate(ApiToken $currentToken): array
    {
        return DB::transaction(function () use ($currentToken): array {
            $currentToken->forceFill(['revoked_at' => now()])->save();

            return $this->issue($currentToken->user);
        });
    }

    public function revoke(ApiToken $token): void
    {
        $token->forceFill(['revoked_at' => now()])->save();
    }
}
