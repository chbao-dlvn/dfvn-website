<?php

namespace Tests\Feature\Api\V1;

use App\Models\User;
use App\Services\AuthTokenService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class UserRoleApiTest extends TestCase
{
    use DatabaseTransactions;

    private function createTokenWithPermissions(array $permissionNames = []): string
    {
        $user = User::factory()->create([
            'login_type' => 0,
            'status' => 1,
        ]);

        if ($permissionNames !== []) {
            $role = Role::create([
                'name' => 'Test Role ' . uniqid(),
                'status' => 1,
                'guard_name' => 'web',
            ]);

            $permissions = collect($permissionNames)->map(
                fn (string $name) => Permission::firstOrCreate([
                    'name' => $name,
                    'guard_name' => 'web',
                ])
            );

            $role->syncPermissions($permissions);
            $user->syncRoles([$role]);
        }

        return app(AuthTokenService::class)->issue($user)['access_token'];
    }

    public function test_authorized_user_can_view_assign_and_remove_user_role(): void
    {
        $token = $this->createTokenWithPermissions(['user-list', 'user-edit']);

        $targetUser = User::factory()->create([
            'login_type' => 0,
            'status' => 1,
        ]);

        $activeRole = Role::create([
            'name' => 'Manager ' . uniqid(),
            'status' => 1,
            'guard_name' => 'web',
        ]);

        $this->withToken($token)
            ->postJson('/api/v1/users/roles/list', ['email' => $targetUser->email])
            ->assertOk()
            ->assertJsonPath('data.role', null);

        $this->withToken($token)
            ->putJson('/api/v1/users/roles', [
                'email' => $targetUser->email,
                'role_id' => $activeRole->id,
            ])
            ->assertOk()
            ->assertJsonPath('data.role.id', $activeRole->id);

        $this->withToken($token)
            ->postJson('/api/v1/users/roles/list', ['email' => $targetUser->email])
            ->assertOk()
            ->assertJsonPath('data.role.id', $activeRole->id);

        $this->withToken($token)
            ->postJson('/api/v1/users/roles/remove', ['email' => $targetUser->email])
            ->assertOk()
            ->assertJsonPath('data.role', null);
    }

    public function test_returns_404_when_user_or_role_not_found(): void
    {
        $token = $this->createTokenWithPermissions(['user-list', 'user-edit']);

        $this->withToken($token)
            ->postJson('/api/v1/users/roles/list', ['email' => 'missing@example.com'])
            ->assertStatus(404);

        $targetUser = User::factory()->create();

        $this->withToken($token)
            ->putJson('/api/v1/users/roles', [
                'email' => $targetUser->email,
                'role_id' => 99999999,
            ])
            ->assertStatus(404);

        $this->withToken($token)
            ->postJson('/api/v1/users/roles/remove', ['email' => 'missing@example.com'])
            ->assertStatus(404);
    }

    public function test_user_without_permissions_receives_403(): void
    {
        $token = $this->createTokenWithPermissions();
        $targetUser = User::factory()->create();
        $role = Role::create([
            'name' => 'Staff ' . uniqid(),
            'status' => 1,
            'guard_name' => 'web',
        ]);

        $this->withToken($token)
            ->postJson('/api/v1/users/roles/list', ['email' => $targetUser->email])
            ->assertStatus(403);

        $this->withToken($token)
            ->putJson('/api/v1/users/roles', [
                'email' => $targetUser->email,
                'role_id' => $role->id,
            ])
            ->assertStatus(403);

        $this->withToken($token)
            ->postJson('/api/v1/users/roles/remove', ['email' => $targetUser->email])
            ->assertStatus(403);
    }

    public function test_user_with_only_list_permission_cannot_assign_or_remove_role(): void
    {
        $token = $this->createTokenWithPermissions(['user-list']);
        $targetUser = User::factory()->create();
        $role = Role::create([
            'name' => 'Staff ' . uniqid(),
            'status' => 1,
            'guard_name' => 'web',
        ]);

        $this->withToken($token)
            ->postJson('/api/v1/users/roles/list', ['email' => $targetUser->email])
            ->assertOk();

        $this->withToken($token)
            ->putJson('/api/v1/users/roles', [
                'email' => $targetUser->email,
                'role_id' => $role->id,
            ])
            ->assertStatus(403);

        $this->withToken($token)
            ->postJson('/api/v1/users/roles/remove', ['email' => $targetUser->email])
            ->assertStatus(403);
    }

    public function test_unauthenticated_user_receives_401(): void
    {
        $this->postJson('/api/v1/users/roles/list', ['email' => 'user@example.com'])
            ->assertStatus(401);

        $this->putJson('/api/v1/users/roles', ['email' => 'user@example.com', 'role_id' => 1])
            ->assertStatus(401);

        $this->postJson('/api/v1/users/roles/remove', ['email' => 'user@example.com'])
            ->assertStatus(401);
    }
}
