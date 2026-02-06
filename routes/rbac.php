<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Rbac\ModuleController;
use App\Http\Controllers\Admin\Rbac\PermissionController;
use App\Http\Controllers\Admin\Rbac\RoleController;
use App\Http\Controllers\Admin\Rbac\UserRoleController;

/*
|--------------------------------------------------------------------------
| RBAC (Role-Based Access Control) Routes
|--------------------------------------------------------------------------
|
| Routes untuk manajemen roles, permissions, dan user access
| Hanya dapat diakses oleh Super Admin
|
*/

Route::prefix('admin/rbac')->name('rbac.')->middleware(['auth', 'superadmin'])->group(function () {
    
    // Modules Management
    Route::prefix('modules')->name('modules.')->group(function () {
        Route::get('/', [ModuleController::class, 'index'])->name('index');
        Route::get('/create', [ModuleController::class, 'create'])->name('create');
        Route::post('/', [ModuleController::class, 'store'])->name('store');
        Route::get('/{module}', [ModuleController::class, 'show'])->name('show');
        Route::get('/{module}/edit', [ModuleController::class, 'edit'])->name('edit');
        Route::put('/{module}', [ModuleController::class, 'update'])->name('update');
        Route::patch('/{module}/toggle-status', [ModuleController::class, 'toggleStatus'])->name('toggle-status');
        Route::delete('/{module}', [ModuleController::class, 'destroy'])->name('destroy');
    });

    // Permissions Management
    Route::prefix('permissions')->name('permissions.')->group(function () {
        Route::get('/', [PermissionController::class, 'index'])->name('index');
        Route::get('/create', [PermissionController::class, 'create'])->name('create');
        Route::post('/', [PermissionController::class, 'store'])->name('store');
        Route::get('/{permission}/edit', [PermissionController::class, 'edit'])->name('edit');
        Route::put('/{permission}', [PermissionController::class, 'update'])->name('update');
        Route::delete('/{permission}', [PermissionController::class, 'destroy'])->name('destroy');
    });

    // Roles Management
    Route::prefix('roles')->name('roles.')->group(function () {
        Route::get('/', [RoleController::class, 'index'])->name('index');
        Route::get('/create', [RoleController::class, 'create'])->name('create');
        Route::post('/', [RoleController::class, 'store'])->name('store');
        Route::get('/{role}', [RoleController::class, 'show'])->name('show');
        Route::get('/{role}/edit', [RoleController::class, 'edit'])->name('edit');
        Route::put('/{role}', [RoleController::class, 'update'])->name('update');
        Route::delete('/{role}', [RoleController::class, 'destroy'])->name('destroy');
        Route::get('/{role}/clone', [RoleController::class, 'clone'])->name('clone');
        Route::post('/{role}/assign-permissions', [RoleController::class, 'assignPermissions'])->name('assign-permissions');
    });

    // User Roles & Permissions Management
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserRoleController::class, 'index'])->name('index');
        Route::get('/create', [UserRoleController::class, 'create'])->name('create');
        Route::post('/', [UserRoleController::class, 'store'])->name('store');
        Route::get('/{user}', [UserRoleController::class, 'show'])->name('show');
        Route::put('/{user}/roles', [UserRoleController::class, 'updateRoles'])->name('update-roles');
        Route::put('/{user}/permissions', [UserRoleController::class, 'updatePermissions'])->name('update-permissions');
        Route::get('/{user}/permissions/json', [UserRoleController::class, 'getPermissions'])->name('get-permissions');
    });
});
