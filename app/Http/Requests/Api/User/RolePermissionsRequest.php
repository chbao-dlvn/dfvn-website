<?php

namespace App\Http\Requests\Api\User;

use App\Http\Requests\Api\ApiFormRequest;

class RolePermissionsRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'permission_ids' => ['required', 'array', 'min:1'],
            'permission_ids.*' => ['integer', 'distinct', 'exists:permissions,id'],
        ];
    }
}
