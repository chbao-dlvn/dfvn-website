<?php

use App\Http\Controllers\Api\PermissionController;
use App\Http\Controllers\Api\RolePermissionController;
use App\Http\Controllers\Api\UserRoleController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware(['api_log', 'throttle:api-v1', 'auth.api'])->group(function () {
    // User Roles
    Route::prefix('users/roles')
        ->controller(UserRoleController::class)
        ->group(function () {
            Route::post('/list', 'show')->name('roles')->middleware('permission:user-list');
            Route::put('/', 'assign')->name('roles')->middleware('permission:user-edit');
            Route::post('/remove', 'remove')->name('roles.remove')->middleware('permission:user-edit');
        });

    // Get all permission
    Route::get('permissions', [PermissionController::class, 'index'])->name('permissions.all')->middleware('permission:permission-list');

    // Role Permissions
    Route::controller(RolePermissionController::class)
        ->group(function () {
            Route::prefix('roles/{roleId}/permissions')
                ->whereNumber('roleId')
                ->group(function () {
                    Route::get('/', 'index')->name('permissions')->middleware('permission:role-list');
                    Route::put('/', 'sync')->name('permissions.sync')->middleware('permission:role-edit');
                    Route::post('/assign', 'assign')->name('permissions.assign')->middleware('permission:role-edit');
                    Route::post('/remove', 'remove')->name('permissions.remove')->middleware('permission:role-edit');
                });
        });
});
