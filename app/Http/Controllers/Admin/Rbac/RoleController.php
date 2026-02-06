<?php

namespace App\Http\Controllers\Admin\Rbac;

use App\Http\Controllers\Controller;
use App\Models\Rbac\Module;
use App\Models\Rbac\Permission;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    /**
     * Display a listing of the roles.
     */
    public function index(Request $request)
    {
        $query = Role::withCount('permissions', 'users');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $roles = $query->orderBy('name')->paginate(15);

        return view('modules.rbac.roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new role.
     */
    public function create()
    {
        $modules = Module::with(['permissions' => function($q) {
            $q->orderBy('name');
        }])->active()->ordered()->get();

        return view('modules.rbac.roles.create', compact('modules'));
    }

    /**
     * Store a newly created role in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
            'guard_name' => 'required|string|in:web,api',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role = Role::create([
            'name' => $request->name,
            'guard_name' => $request->guard_name,
        ]);

        if ($request->has('permissions')) {
            $permissions = Permission::whereIn('id', $request->permissions)->get();
            $role->syncPermissions($permissions);
        }

        return redirect()->route('rbac.roles.index')
            ->with('success', 'Role berhasil dibuat.');
    }

    /**
     * Display the specified role.
     */
    public function show(Role $role)
    {
        $role->load('permissions');
        $modules = Module::with(['permissions' => function($q) {
            $q->orderBy('name');
        }])->active()->ordered()->get();

        // Group role permissions by module
        $rolePermissions = $role->permissions->pluck('id')->toArray();

        return view('modules.rbac.roles.show', compact('role', 'modules', 'rolePermissions'));
    }

    /**
     * Show the form for editing the specified role.
     */
    public function edit(Role $role)
    {
        $modules = Module::with(['permissions' => function($q) {
            $q->orderBy('name');
        }])->active()->ordered()->get();

        $rolePermissions = $role->permissions->pluck('id')->toArray();

        return view('modules.rbac.roles.edit', compact('role', 'modules', 'rolePermissions'));
    }

    /**
     * Update the specified role in storage.
     */
    public function update(Request $request, Role $role)
    {
        // Prevent editing Super Admin role name
        if ($role->name === 'Super Admin' && $request->name !== 'Super Admin') {
            return back()->with('error', 'Tidak dapat mengubah nama role Super Admin.');
        }

        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $role->id,
            'guard_name' => 'required|string|in:web,api',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role->update([
            'name' => $request->name,
            'guard_name' => $request->guard_name,
        ]);

        if ($request->has('permissions')) {
            $permissions = Permission::whereIn('id', $request->permissions)->get();
            $role->syncPermissions($permissions);
        } else {
            $role->syncPermissions([]);
        }

        return redirect()->route('rbac.roles.index')
            ->with('success', 'Role berhasil diperbarui.');
    }

    /**
     * Remove the specified role from storage.
     */
    public function destroy(Role $role)
    {
        // Prevent deleting Super Admin role
        if ($role->name === 'Super Admin') {
            return back()->with('error', 'Tidak dapat menghapus role Super Admin.');
        }

        // Check if role has users
        if ($role->users()->count() > 0) {
            return back()->with('error', 'Tidak dapat menghapus role yang masih memiliki user.');
        }

        $role->delete();

        return redirect()->route('rbac.roles.index')
            ->with('success', 'Role berhasil dihapus.');
    }

    /**
     * Assign permissions to role (bulk update)
     */
    public function assignPermissions(Request $request, Role $role)
    {
        $request->validate([
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        if ($request->has('permissions')) {
            $permissions = Permission::whereIn('id', $request->permissions)->get();
            $role->syncPermissions($permissions);
        } else {
            $role->syncPermissions([]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Permissions berhasil diperbarui.',
            'permissions_count' => $role->permissions()->count(),
        ]);
    }

    /**
     * Clone a role with its permissions
     */
    public function clone(Role $role)
    {
        $newRole = Role::create([
            'name' => $role->name . ' (Copy)',
            'guard_name' => $role->guard_name,
        ]);

        $newRole->syncPermissions($role->permissions);

        return redirect()->route('rbac.roles.edit', $newRole)
            ->with('success', 'Role berhasil diduplikasi. Silakan ubah nama role.');
    }
}
