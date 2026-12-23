<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\User\RolePermissionsRequest;
use App\Http\Requests\Api\User\SyncRolePermissionsRequest;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionController extends Controller
{
    use ApiResponse;

    public function index(int $roleId): JsonResponse
    {
        $role = Role::with('permissions:id,name')->find($roleId, ['id', 'name']);

        if (! $role) {
            return $this->error('Role not found', 404);
        }

        return $this->success('Role permissions retrieved successfully', [
            'role' => [
                'id' => $role->id,
                'name' => $role->name,
            ],
            'permissions' => $role->permissions->map(fn ($permission) => [
                'id' => $permission->id,
                'name' => $permission->name,
            ])->values(),
        ]);
    }

    public function sync(SyncRolePermissionsRequest $request, int $roleId): JsonResponse
    {
        $role = Role::find($roleId, ['id', 'guard_name']);

        if (! $role) {
            return $this->error('Role not found', 404);
        }

        $permissionIds = array_values(array_map('intval', $request->validated('permission_ids')));
        $permissions = Permission::whereIn('id', $permissionIds)->get();
        $role->syncPermissions($permissions);

        return $this->success('Role permissions synchronized successfully', [
            'role_id' => $role->id,
            'permission_ids' => $permissionIds,
        ]);
    }

    public function assign(RolePermissionsRequest $request, int $roleId): JsonResponse
    {
        $role = Role::find($roleId, ['id', 'guard_name']);

        if (! $role) {
            return $this->error('Role not found', 404);
        }

        $permissionIds = array_values(array_map('intval', $request->validated('permission_ids')));
        $permissions = Permission::whereIn('id', $permissionIds)->get();
        $role->givePermissionTo($permissions);

        return $this->success('Permissions assigned successfully', [
            'role_id' => $role->id,
            'permission_ids' => $permissionIds,
        ]);
    }

    public function remove(RolePermissionsRequest $request, int $roleId): JsonResponse
    {
        $role = Role::find($roleId, ['id', 'guard_name']);

        if (! $role) {
            return $this->error('Role not found', 404);
        }

        $permissionIds = array_values(array_map('intval', $request->validated('permission_ids')));
        $role->permissions()->detach($permissionIds);
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return $this->success('Permissions removed successfully', [
            'role_id' => $role->id,
            'permission_ids' => $permissionIds,
        ]);
    }
}
