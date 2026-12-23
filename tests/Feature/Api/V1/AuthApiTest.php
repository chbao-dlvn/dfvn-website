<?php

namespace Tests\Feature\Api\V1;

use App\Models\ApiToken;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use DatabaseTransactions;

    public function test_user_can_login_refresh_with_rotation_and_logout(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('secret-123'),
            'login_type' => 0,
            'status' => 1,
        ]);

        $loginResponse = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'secret-123',
        ]);

        $loginResponse->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.token_type', 'Bearer')
            ->assertJsonPath('data.access_token_expires_in', 900)
            ->assertJsonPath('data.refresh_token_expires_in', 2592000)
            ->assertJsonPath('data.user.email', $user->email);

        $accessToken = $loginResponse->json('data.access_token');
        $refreshToken = $loginResponse->json('data.refresh_token');

        $refreshResponse = $this->postJson('/api/v1/auth/refresh', [
            'refresh_token' => $refreshToken,
        ]);

        $refreshResponse->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.token_type', 'Bearer')
            ->assertJsonPath('data.access_token_expires_in', 900)
            ->assertJsonPath('data.refresh_token_expires_in', 2592000);

        $newAccessToken = $refreshResponse->json('data.access_token');
        $newRefreshToken = $refreshResponse->json('data.refresh_token');

        $this->assertNotSame($accessToken, $newAccessToken);
        $this->assertNotSame($refreshToken, $newRefreshToken);

        // Old refresh token must be invalidated after rotation
        $this->postJson('/api/v1/auth/refresh', [
            'refresh_token' => $refreshToken,
        ])->assertStatus(401);

        $this->withToken($newAccessToken)
            ->postJson('/api/v1/auth/logout')
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->withToken($newAccessToken)
            ->getJson('/api/v1/permissions')
            ->assertStatus(401);

        $this->withToken($accessToken)
            ->getJson('/api/v1/permissions')
            ->assertStatus(401);
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('secret-123'),
            'login_type' => 0,
            'status' => 1,
        ]);

        $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertStatus(401)
            ->assertJsonPath('success', false);

        $this->postJson('/api/v1/auth/login', [
            'email' => 'not-found@example.com',
            'password' => 'secret-123',
        ])->assertStatus(401)
            ->assertJsonPath('success', false);
    }

    public function test_login_fails_validation_with_invalid_payload(): void
    {
        $this->postJson('/api/v1/auth/login', [])
            ->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['success', 'message', 'errors' => ['email', 'password']]);

        $this->postJson('/api/v1/auth/login', [
            'email' => 'invalid-email',
            'password' => 'secret-123',
        ])->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['success', 'message', 'errors' => ['email']]);
    }

    public function test_ineligible_user_cannot_login_when_login_type_is_invalid(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('secret-123'),
            'login_type' => 1,
            'status' => 1,
        ]);

        $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'secret-123',
        ])->assertStatus(403)
            ->assertJsonPath('success', false);
    }

    public function test_ineligible_user_cannot_login_when_status_is_inactive(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('secret-123'),
            'login_type' => 0,
            'status' => 0,
        ]);

        $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'secret-123',
        ])->assertStatus(403)
            ->assertJsonPath('success', false);
    }

    public function test_refresh_fails_with_missing_invalid_or_expired_token(): void
    {
        $this->postJson('/api/v1/auth/refresh', [])
            ->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['success', 'message', 'errors' => ['refresh_token']]);

        $this->postJson('/api/v1/auth/refresh', [
            'refresh_token' => 'non-existent-refresh-token',
        ])->assertStatus(401)
            ->assertJsonPath('success', false);

        $user = User::factory()->create([
            'password' => Hash::make('secret-123'),
            'login_type' => 0,
            'status' => 1,
        ]);

        $loginResponse = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'secret-123',
        ])->assertOk();

        $refreshToken = $loginResponse->json('data.refresh_token');

        ApiToken::where('refresh_token_hash', hash('sha256', $refreshToken))
            ->update(['refresh_expires_at' => now()->subMinute()]);

        $this->postJson('/api/v1/auth/refresh', [
            'refresh_token' => $refreshToken,
        ])->assertStatus(401)
            ->assertJsonPath('success', false);
    }

    public function test_refresh_fails_if_user_becomes_ineligible(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('secret-123'),
            'login_type' => 0,
            'status' => 1,
        ]);

        $loginResponse = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'secret-123',
        ])->assertOk();

        $refreshToken = $loginResponse->json('data.refresh_token');

        $user->forceFill(['status' => 0])->save();

        $this->postJson('/api/v1/auth/refresh', [
            'refresh_token' => $refreshToken,
        ])->assertStatus(403)
            ->assertJsonPath('success', false);

        // Token must be revoked after failed refresh due to ineligible user
        $user->forceFill(['status' => 1])->save();

        $this->postJson('/api/v1/auth/refresh', [
            'refresh_token' => $refreshToken,
        ])->assertStatus(401);
    }

    public function test_logout_and_protected_routes_fail_when_unauthenticated_expired_or_ineligible(): void
    {
        $this->postJson('/api/v1/auth/logout')
            ->assertStatus(401);

        $this->withToken('invalid-access-token')
            ->postJson('/api/v1/auth/logout')
            ->assertStatus(401);

        $user = User::factory()->create([
            'password' => Hash::make('secret-123'),
            'login_type' => 0,
            'status' => 1,
        ]);

        $loginResponse = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'secret-123',
        ])->assertOk();

        $accessToken = $loginResponse->json('data.access_token');

        // User becomes inactive while access token is still valid
        $user->forceFill(['status' => 0])->save();

        $this->withToken($accessToken)
            ->getJson('/api/v1/permissions')
            ->assertStatus(403);

        // Expired access token
        $user->forceFill(['status' => 1])->save();

        ApiToken::where('access_token_hash', hash('sha256', $accessToken))
            ->update(['access_expires_at' => now()->subMinute()]);

        $this->withToken($accessToken)
            ->getJson('/api/v1/permissions')
            ->assertStatus(401);
    }

    public function test_old_refresh_token_cannot_be_reused_after_rotation(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('secret-123'),
            'login_type' => 0,
            'status' => 1,
        ]);

        $loginResponse = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'secret-123',
        ])->assertOk();

        $oldRefreshToken = $loginResponse->json('data.refresh_token');

        $this->postJson('/api/v1/auth/refresh', [
            'refresh_token' => $oldRefreshToken,
        ])->assertOk();

        $this->postJson('/api/v1/auth/refresh', [
            'refresh_token' => $oldRefreshToken,
        ])->assertStatus(401)
            ->assertJsonPath('success', false);
    }

    public function test_inactive_user_cannot_continue_using_access_token(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('secret-123'),
            'login_type' => 0,
            'status' => 1,
        ]);

        $loginResponse = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'secret-123',
        ])->assertOk();

        $accessToken = $loginResponse->json('data.access_token');

        $user->forceFill(['status' => 0])->save();

        $this->withToken($accessToken)
            ->getJson('/api/v1/permissions')
            ->assertStatus(403)
            ->assertJsonPath('success', false);
    }

    public function test_login_returns_429_after_exceeding_max_failed_attempts(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('secret-123'),
            'login_type' => 0,
            'status' => 1,
        ]);

        $ip = '10.' . rand(1, 254) . '.' . rand(1, 254) . '.' . rand(1, 254);
        $maxAttempts = env('MAX_LOGIN_ATTEMPTS', 5);

        for ($i = 1; $i <= $maxAttempts; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => $ip])
                ->postJson('/api/v1/auth/login', [
                    'email' => $user->email,
                    'password' => 'wrong-password',
                ])
                ->assertStatus(401)
                ->assertJsonPath('success', false);
        }

        $this->withServerVariables(['REMOTE_ADDR' => $ip])
            ->postJson('/api/v1/auth/login', [
                'email' => $user->email,
                'password' => 'wrong-password',
            ])
            ->assertStatus(429)
            ->assertJsonPath('success', false);
    }

    public function test_refresh_returns_429_when_rate_limit_exceeded(): void
    {
        $ip = '10.' . rand(1, 254) . '.' . rand(1, 254) . '.' . rand(1, 254);

        for ($i = 1; $i <= 10; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => $ip])
                ->postJson('/api/v1/auth/refresh', [
                    'refresh_token' => 'invalid-refresh-token',
                ])
                ->assertStatus(401);
        }

        $this->withServerVariables(['REMOTE_ADDR' => $ip])
            ->postJson('/api/v1/auth/refresh', [
                'refresh_token' => 'invalid-refresh-token',
            ])
            ->assertStatus(429)
            ->assertJsonPath('success', false);
    }
}
