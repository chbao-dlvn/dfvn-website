<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Auth\LoginRequest;
use App\Http\Requests\Api\Auth\RefreshTokenRequest;
use App\Models\ApiToken;
use App\Models\User;
use App\Services\AuthTokenService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    use ApiResponse;

    public function __construct(private readonly AuthTokenService $tokens) {}

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    public function login(LoginRequest $request): JsonResponse
    {
        // Generate a unique throttle key based on email and client IP address
        $throttleKey = Str::lower($request->input('email')) . '|' . $request->ip();

        $maxAttempts = env('MAX_LOGIN_ATTEMPTS', 5);;
        $decayMinutes = env('LOCKOUT_TIME', 15);

        // Check rate limit
        if (RateLimiter::tooManyAttempts($throttleKey, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $minutes = ceil($seconds / 60);

            return $this->error("Too many failed attempts. Please try again in $minutes minutes.", 429);
        }

        // Increment failed login attempt counter
        RateLimiter::hit($throttleKey, $decayMinutes * 60);

        $user = User::query()
            ->select(['id', 'email', 'password', 'login_type', 'status'])
            ->where('email', $request->validated('email'))
            ->first();

        if (! $user || ! Hash::check($request->validated('password'), $user->password)) {
            return $this->error('Invalid credentials', 401);
        }

        if ((int) $user->login_type !== 0 || (int) $user->status !== 1) {
            return $this->error('Account is not eligible to login', 403);
        }

        $tokenData = $this->tokens->issue($user);
        $tokenData['user'] = [
            'id' => $user->id,
            'email' => $user->email,
        ];
        RateLimiter::clear($throttleKey);

        return $this->success('Login successful', $tokenData);
    }

    public function refresh(RefreshTokenRequest $request): JsonResponse
    {
        $token = $this->tokens->findActiveByRefreshToken($request->validated('refresh_token'));

        if (! $token || ! $token->user) {
            return $this->error('Invalid or expired refresh token', 401);
        }

        if ((int) $token->user->login_type !== 0 || (int) $token->user->status !== 1) {
            $this->tokens->revoke($token);

            return $this->error('Account is not eligible to login', 403);
        }

        return $this->success('Token refreshed successfully', $this->tokens->rotate($token));
    }

    public function logout(Request $request): JsonResponse
    {
        $token = $request->attributes->get('api_token');

        if ($token instanceof ApiToken) {
            $this->tokens->revoke($token);
        }

        return $this->success('Logged out successfully');
    }
}
