<?php

namespace App\Http\Controllers\Api;

use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\User\AssignUserRoleRequest;
use App\Http\Requests\Api\User\UserEmailRequest;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Spatie\Permission\Models\Role;

class UserRoleController extends Controller
{
    use ApiResponse;

    public function show(UserEmailRequest $request): JsonResponse
    {
        $user = User::with(['roles.permissions:id,name'])
            ->where('email', $request->validated('email'))
            ->first(['id', 'email']);

        if (! $user) {
            return $this->error('User not found', 404);
        }

        $currentRole = $user->roles->first();

        $roleData = $currentRole ? [
            'id' => $currentRole->id,
            'name' => $currentRole->name,
            'permissions' => $currentRole->permissions->map(fn ($permission) => [
                'id' => $permission->id,
                'name' => $permission->name,
            ])->values(),
        ] : null;

        return $this->success('User role retrieved successfully', [
            'email' => $user->email,
            'role' => $roleData,
        ]);
    }

    public function assign(AssignUserRoleRequest $request): JsonResponse
    {
        $user = User::where('email', $request->validated('email'))->first(['id', 'email']);

        if (! $user) {
            return $this->error('User not found', 404);
        }

        $role = Role::find($request->validated('role_id'), ['id', 'name', 'guard_name']);

        if (! $role) {
            return $this->error('Role not found', 404);
        }

        $user->update([
            'status' => EnumCommon::STATUS_ACTIVE
        ]);

        $user->syncRoles([$role]);

        return $this->success('Role assigned successfully', [
            'email' => $user->email,
            'role' => [
                'id' => $role->id,
                'name' => $role->name,
            ],
        ]);
    }

    public function remove(UserEmailRequest $request): JsonResponse
    {
        $user = User::where('email', $request->validated('email'))->first(['id', 'email']);

        if (! $user) {
            return $this->error('User not found', 404);
        }

        $user->update([
            'status' => EnumCommon::STATUS_INACTIVE
        ]);


        $user->syncRoles([]);

        return $this->success('Role removed successfully', [
            'email' => $user->email,
            'role' => null,
        ]);
    }
}
