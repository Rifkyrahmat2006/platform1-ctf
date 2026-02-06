<?php

namespace App\Http\Controllers\Admin\Rbac;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Rbac\Module;
use App\Models\Rbac\Permission;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class UserRoleController extends Controller
{
    /**
     * Display a listing of users with their roles.
     */
    public function index(Request $request)
    {
        $query = User::with('roles');

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('username', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('role')) {
            $query->whereHas('roles', function($q) use ($request) {
                $q->where('id', $request->role);
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status == 'active');
        }

        $users = $query->orderBy('name')->paginate(15);
        $roles = Role::orderBy('name')->get();

        return view('modules.rbac.users.index', compact('users', 'roles'));
    }

    /**
     * Show create user form.
     */
    public function create()
    {
        $roles = Role::orderBy('name')->get();
        $modules = Module::with(['permissions' => function($q) {
            $q->orderBy('name');
        }])->active()->ordered()->get();

        return view('modules.rbac.users.create', compact('roles', 'modules'));
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'username' => 'nullable|string|max:255|unique:users,username',
            'password' => 'required|string|min:8|confirmed',
            'roles' => 'nullable|array',
            'roles.*' => 'exists:roles,id',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'username' => $request->username,
            'password' => bcrypt($request->password),
            'is_active' => $request->has('is_active'),
        ]);

        // Assign roles
        if ($request->has('roles')) {
            $roles = Role::whereIn('id', $request->roles)->get();
            $user->assignRole($roles);
        }

        // Assign direct permissions
        if ($request->has('permissions')) {
            $permissions = Permission::whereIn('id', $request->permissions)->get();
            $user->givePermissionTo($permissions);
        }

        return redirect()->route('rbac.users.show', $user)->with('success', 'User berhasil dibuat.');
    }

    /**
     * Show user roles and permissions management.
     */
    public function show(User $user)
    {
        $user->load(['roles', 'permissions']);
        
        $roles = Role::orderBy('name')->get();
        $modules = Module::with(['permissions' => function($q) {
            $q->orderBy('name');
        }])->active()->ordered()->get();

        // Get user's direct permissions
        $userDirectPermissions = $user->getDirectPermissions()->pluck('id')->toArray();
        
        // Get all user's permissions (including from roles)
        $userAllPermissions = $user->getAllPermissions()->pluck('id')->toArray();

        return view('modules.rbac.users.show', compact('user', 'roles', 'modules', 'userDirectPermissions', 'userAllPermissions'));
    }

    /**
     * Update user roles
     */
    public function updateRoles(Request $request, User $user)
    {
        $request->validate([
            'roles' => 'nullable|array',
            'roles.*' => 'exists:roles,id',
        ]);

        if ($request->has('roles')) {
            $roles = Role::whereIn('id', $request->roles)->get();
            $user->syncRoles($roles);
        } else {
            $user->syncRoles([]);
        }

        return back()->with('success', 'Roles user berhasil diperbarui.');
    }

    /**
     * Update user direct permissions
     */
    public function updatePermissions(Request $request, User $user)
    {
        $request->validate([
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        if ($request->has('permissions')) {
            $permissions = Permission::whereIn('id', $request->permissions)->get();
            $user->syncPermissions($permissions);
        } else {
            $user->syncPermissions([]);
        }

        return back()->with('success', 'Permissions user berhasil diperbarui.');
    }

    /**
     * Get user permissions as JSON (for AJAX)
     */
    public function getPermissions(User $user)
    {
        return response()->json([
            'direct_permissions' => $user->getDirectPermissions()->pluck('id'),
            'role_permissions' => $user->getPermissionsViaRoles()->pluck('id'),
            'all_permissions' => $user->getAllPermissions()->pluck('id'),
            'roles' => $user->roles->pluck('id'),
        ]);
    }
}
