<?php

namespace Tests\Feature\Api\V1;

use App\Models\User;
use App\Services\AuthTokenService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RolePermissionApiTest extends TestCase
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
                fn(string $name) => Permission::firstOrCreate([
                    'name' => $name,
                    'guard_name' => 'web',
                ])
            );

            $role->syncPermissions($permissions);
            $user->syncRoles([$role]);
        }

        return app(AuthTokenService::class)->issue($user)['access_token'];
    }

    public function test_authorized_user_can_list_sync_assign_and_remove_role_permissions(): void
    {
        $token = $this->createTokenWithPermissions(['role-list', 'role-edit', 'permission-list']);

        $role = Role::create([
            'name' => 'Staff ' . uniqid(),
            'status' => 1,
            'guard_name' => 'web',
        ]);

        $p1 = Permission::where('name', 'role-list')->firstOrFail();
        $p2 = Permission::where('name', 'permission-list')->firstOrFail();

        $this->withToken($token)
            ->putJson("/api/v1/roles/{$role->id}/permissions", [
                'permission_ids' => [$p1->id],
            ])
            ->assertOk()
            ->assertJsonPath('data.permission_ids', [$p1->id]);

        $this->withToken($token)
            ->postJson("/api/v1/roles/{$role->id}/permissions/assign", [
                'permission_ids' => [$p1->id, $p2->id],
            ])
            ->assertOk();

        $this->withToken($token)
            ->getJson("/api/v1/roles/{$role->id}/permissions")
            ->assertOk()
            ->assertJsonCount(2, 'data.permissions');

        $this->withToken($token)
            ->postJson("/api/v1/roles/{$role->id}/permissions/remove", [
                'permission_ids' => [$p2->id],
            ])
            ->assertOk();

        $this->withToken($token)
            ->getJson("/api/v1/roles/{$role->id}/permissions")
            ->assertOk()
            ->assertJsonCount(1, 'data.permissions');

        $this->withToken($token)
            ->putJson("/api/v1/roles/{$role->id}/permissions", [
                'permission_ids' => [],
            ])
            ->assertOk();

        $this->withToken($token)
            ->getJson("/api/v1/roles/{$role->id}/permissions")
            ->assertOk()
            ->assertJsonCount(0, 'data.permissions');

        $this->withToken($token)
            ->getJson('/api/v1/permissions')
            ->assertOk()
            ->assertJsonPath('success', true);
    }

    public function test_returns_404_when_role_not_found(): void
    {
        $token = $this->createTokenWithPermissions(['role-list', 'role-edit']);
        $p1 = Permission::firstOrCreate(['name' => 'role-list', 'guard_name' => 'web']);

        $this->withToken($token)
            ->getJson('/api/v1/roles/99999999/permissions')
            ->assertStatus(404);

        $this->withToken($token)
            ->putJson('/api/v1/roles/99999999/permissions', ['permission_ids' => [$p1->id]])
            ->assertStatus(404);

        $this->withToken($token)
            ->postJson('/api/v1/roles/99999999/permissions/assign', ['permission_ids' => [$p1->id]])
            ->assertStatus(404);

        $this->withToken($token)
            ->postJson('/api/v1/roles/99999999/permissions/remove', ['permission_ids' => [$p1->id]])
            ->assertStatus(404);
    }

    public function test_user_without_permissions_receives_403(): void
    {
        $token = $this->createTokenWithPermissions();
        $role = Role::create([
            'name' => 'Staff ' . uniqid(),
            'status' => 1,
            'guard_name' => 'web',
        ]);
        $p1 = Permission::firstOrCreate(['name' => 'role-list', 'guard_name' => 'web']);

        $this->withToken($token)
            ->getJson("/api/v1/roles/{$role->id}/permissions")
            ->assertStatus(403);

        $this->withToken($token)
            ->putJson("/api/v1/roles/{$role->id}/permissions", ['permission_ids' => [$p1->id]])
            ->assertStatus(403);

        $this->withToken($token)
            ->postJson("/api/v1/roles/{$role->id}/permissions/assign", ['permission_ids' => [$p1->id]])
            ->assertStatus(403);

        $this->withToken($token)
            ->postJson("/api/v1/roles/{$role->id}/permissions/remove", ['permission_ids' => [$p1->id]])
            ->assertStatus(403);

        $this->withToken($token)
            ->getJson('/api/v1/permissions')
            ->assertStatus(403);
    }

    public function test_user_with_only_read_permissions_cannot_modify_role_permissions(): void
    {
        $token = $this->createTokenWithPermissions(['role-list', 'permission-list']);
        $role = Role::create([
            'name' => 'Staff ' . uniqid(),
            'status' => 1,
            'guard_name' => 'web',
        ]);
        $p1 = Permission::where('name', 'role-list')->firstOrFail();

        $this->withToken($token)
            ->getJson("/api/v1/roles/{$role->id}/permissions")
            ->assertOk();

        $this->withToken($token)
            ->getJson('/api/v1/permissions')
            ->assertOk();

        $this->withToken($token)
            ->putJson("/api/v1/roles/{$role->id}/permissions", ['permission_ids' => [$p1->id]])
            ->assertStatus(403);

        $this->withToken($token)
            ->postJson("/api/v1/roles/{$role->id}/permissions/assign", ['permission_ids' => [$p1->id]])
            ->assertStatus(403);

        $this->withToken($token)
            ->postJson("/api/v1/roles/{$role->id}/permissions/remove", ['permission_ids' => [$p1->id]])
            ->assertStatus(403);
    }

    public function test_unauthenticated_user_receives_401(): void
    {
        $this->getJson('/api/v1/roles/1/permissions')->assertStatus(401);
        $this->putJson('/api/v1/roles/1/permissions', ['permission_ids' => []])->assertStatus(401);
        $this->postJson('/api/v1/roles/1/permissions/assign', ['permission_ids' => [1]])->assertStatus(401);
        $this->postJson('/api/v1/roles/1/permissions/remove', ['permission_ids' => [1]])->assertStatus(401);
        $this->getJson('/api/v1/permissions')->assertStatus(401);
    }

    public function test_user_with_only_modify_permission_cannot_access_list_endpoints(): void
    {
        $token = $this->createTokenWithPermissions(['role-edit']);

        $role = Role::create([
            'name' => 'Staff ' . uniqid(),
            'status' => 1,
            'guard_name' => 'web',
        ]);

        $permission = Permission::firstOrCreate([
            'name' => 'role-list',
            'guard_name' => 'web',
        ]);

        $this->withToken($token)
            ->putJson("/api/v1/roles/{$role->id}/permissions", [
                'permission_ids' => [$permission->id],
            ])
            ->assertOk();

        $this->withToken($token)
            ->postJson("/api/v1/roles/{$role->id}/permissions/assign", [
                'permission_ids' => [$permission->id],
            ])
            ->assertOk();

        $this->withToken($token)
            ->postJson("/api/v1/roles/{$role->id}/permissions/remove", [
                'permission_ids' => [$permission->id],
            ])
            ->assertOk();

        $this->withToken($token)
            ->getJson("/api/v1/roles/{$role->id}/permissions")
            ->assertStatus(403);

        $this->withToken($token)
            ->getJson('/api/v1/permissions')
            ->assertStatus(403);
    }
}
