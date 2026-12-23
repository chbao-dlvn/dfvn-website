<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    use ApiResponse;

    public function index(): JsonResponse
    {        
        $permissions = Permission::query()
            ->select(['id', 'name'])
            ->orderBy('id')
            ->get();

        return $this->success('Permissions retrieved successfully', [
            'permissions' => $permissions,
        ]);
    }
}
