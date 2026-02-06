<?php

namespace App\Http\Controllers\Admin\Rbac;

use App\Http\Controllers\Controller;
use App\Models\Rbac\Module;
use App\Models\Rbac\Permission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    /**
     * Display a listing of the permissions grouped by module.
     */
    public function index(Request $request)
    {
        $query = Permission::with('module');

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('module_id')) {
            $query->where('module_id', $request->module_id);
        }

        $permissions = $query->orderBy('module_id')->orderBy('name')->get();
        $modules = Module::active()->ordered()->get();

        return view('modules.rbac.permissions.index', compact('permissions', 'modules'));
    }

    /**
     * Show the form for creating a new permission.
     */
    public function create()
    {
        $modules = Module::active()->ordered()->get();
        return view('modules.rbac.permissions.create', compact('modules'));
    }

    /**
     * Store a newly created permission in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name',
            'module_id' => 'nullable|exists:rbac_modules,id',
            'description' => 'nullable|string|max:500',
            'guard_name' => 'required|string|in:web,api',
        ]);

        Permission::create([
            'name' => $request->name,
            'module_id' => $request->module_id,
            'description' => $request->description,
            'guard_name' => $request->guard_name,
        ]);

        return redirect()->route('rbac.permissions.index')
            ->with('success', 'Permission berhasil dibuat.');
    }

    /**
     * Show the form for editing the specified permission.
     */
    public function edit($id)
    {
        $permission = Permission::findOrFail($id);
        $modules = Module::active()->ordered()->get();
        return view('modules.rbac.permissions.edit', compact('permission', 'modules'));
    }

    /**
     * Update the specified permission in storage.
     */
    public function update(Request $request, $id)
    {
        $permission = Permission::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name,' . $permission->id,
            'module_id' => 'nullable|exists:rbac_modules,id',
            'description' => 'nullable|string|max:500',
            'guard_name' => 'required|string|in:web,api',
        ]);

        $permission->update([
            'name' => $request->name,
            'module_id' => $request->module_id,
            'description' => $request->description,
            'guard_name' => $request->guard_name,
        ]);

        // Clear permission cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('rbac.permissions.index')
            ->with('success', 'Permission berhasil diperbarui.');
    }

    /**
     * Remove the specified permission from storage.
     */
    public function destroy($id)
    {
        $permission = Permission::findOrFail($id);
        
        // Check if permission is assigned to any role
        if ($permission->roles()->count() > 0) {
            return back()->with('error', 'Tidak dapat menghapus permission yang masih digunakan oleh role.');
        }

        $permission->delete();

        // Clear permission cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('rbac.permissions.index')
            ->with('success', 'Permission berhasil dihapus.');
    }
}
