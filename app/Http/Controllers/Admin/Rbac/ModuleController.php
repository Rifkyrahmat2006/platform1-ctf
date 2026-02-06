<?php

namespace App\Http\Controllers\Admin\Rbac;

use App\Http\Controllers\Controller;
use App\Models\Rbac\Module;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    /**
     * Display a listing of the modules.
     */
    public function index(Request $request)
    {
        $query = Module::withCount('permissions');

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('slug', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status == 'active');
        }

        $modules = $query->ordered()->paginate(15);

        return view('modules.rbac.modules.index', compact('modules'));
    }

    /**
     * Show the form for creating a new module.
     */
    public function create()
    {
        return view('modules.rbac.modules.create');
    }

    /**
     * Store a newly created module in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:rbac_modules,slug',
            'icon' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        Module::create([
            'name' => $request->name,
            'slug' => $request->slug,
            'icon' => $request->icon,
            'description' => $request->description,
            'order' => $request->order ?? 0,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('rbac.modules.index')
            ->with('success', 'Modul berhasil dibuat.');
    }

    /**
     * Display the specified module.
     */
    public function show(Module $module)
    {
        $module->load('permissions');
        return view('modules.rbac.modules.show', compact('module'));
    }

    /**
     * Show the form for editing the specified module.
     */
    public function edit(Module $module)
    {
        return view('modules.rbac.modules.edit', compact('module'));
    }

    /**
     * Update the specified module in storage.
     */
    public function update(Request $request, Module $module)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:rbac_modules,slug,' . $module->id,
            'icon' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $module->update([
            'name' => $request->name,
            'slug' => $request->slug,
            'icon' => $request->icon,
            'description' => $request->description,
            'order' => $request->order ?? 0,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('rbac.modules.index')
            ->with('success', 'Modul berhasil diperbarui.');
    }

    /**
     * Remove the specified module from storage.
     */
    public function destroy(Module $module)
    {
        // Check if module has permissions
        if ($module->permissions()->count() > 0) {
            return back()->with('error', 'Tidak dapat menghapus modul yang masih memiliki permission.');
        }

        $module->delete();

        return redirect()->route('rbac.modules.index')
            ->with('success', 'Modul berhasil dihapus.');
    }

    /**
     * Toggle module status
     */
    public function toggleStatus(Module $module)
    {
        $module->update(['is_active' => !$module->is_active]);

        return back()->with('success', 'Status modul berhasil diubah.');
    }
}
