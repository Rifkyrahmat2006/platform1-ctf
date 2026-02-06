<?php

namespace App\Http\Controllers\Admin\CRM;

use App\Models\CRM\Service;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ServiceController extends Controller
{
    /**
     * Display a listing of services.
     */
    public function index(Request $request)
    {
        $active = 'CRM Services';
        
        $query = Service::query();

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter by status
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'name');
        $sortOrder = $request->get('sort_order', 'asc');
        $allowedSorts = ['name', 'service_number', 'created_at'];
        
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        }

        $services = $query->withCount('projects')->paginate(10)->withQueryString();

        // Stats
        $serviceStats = [
            'total' => Service::count(),
            'active' => Service::where('is_active', true)->count(),
            'inactive' => Service::where('is_active', false)->count(),
        ];

        return view('admin.CRM.services.index', compact(
            'active',
            'services',
            'serviceStats'
        ));
    }

    /**
     * Show the form for creating a new service.
     */
    public function create()
    {
        $active = 'Tambah Service';
        return view('admin.CRM.services.create', compact('active'));
    }

    /**
     * Store a newly created service.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'service_number' => 'required|string|max:50|unique:crm_services,service_number',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ], [
            'name.required' => 'Nama service wajib diisi.',
            'service_number.required' => 'Nomor service wajib diisi.',
            'service_number.unique' => 'Nomor service sudah digunakan.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Service::create([
            'name' => $request->name,
            'service_number' => $request->service_number,
            'description' => $request->description,
            'is_active' => $request->has('is_active') ? true : false,
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);

        return redirect()->route('crm.services.index')
            ->with('success', 'Service berhasil ditambahkan.');
    }

    /**
     * Display the specified service.
     */
    public function show($id)
    {
        $service = Service::with(['projects.client', 'createdBy', 'updatedBy'])
            ->findOrFail($id);
        
        $active = 'Detail Service: ' . $service->name;

        return view('admin.CRM.services.show', compact('active', 'service'));
    }

    /**
     * Show the form for editing the specified service.
     */
    public function edit($id)
    {
        $service = Service::findOrFail($id);
        $active = 'Edit Service: ' . $service->name;

        return view('admin.CRM.services.edit', compact('active', 'service'));
    }

    /**
     * Update the specified service.
     */
    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'service_number' => 'required|string|max:50|unique:crm_services,service_number,' . $id,
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ], [
            'name.required' => 'Nama service wajib diisi.',
            'service_number.required' => 'Nomor service wajib diisi.',
            'service_number.unique' => 'Nomor service sudah digunakan.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $service->update([
            'name' => $request->name,
            'service_number' => $request->service_number,
            'description' => $request->description,
            'is_active' => $request->has('is_active') ? true : false,
            'updated_by' => Auth::id(),
        ]);

        return redirect()->route('crm.services.index')
            ->with('success', 'Service berhasil diperbarui.');
    }

    /**
     * Remove the specified service.
     */
    public function destroy($id)
    {
        $service = Service::findOrFail($id);

        // Check if service has projects
        if ($service->projects()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Service tidak dapat dihapus karena masih memiliki project terkait.'
            ], 422);
        }

        $service->delete();

        return response()->json([
            'success' => true,
            'message' => 'Service berhasil dihapus.'
        ]);
    }

    /**
     * Get service data for AJAX edit.
     */
    public function editAjax(Request $request)
    {
        $service = Service::find($request->id);
        
        if (!$service) {
            return response()->json([
                'success' => false,
                'message' => 'Service tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $service
        ]);
    }

    /**
     * Toggle service active status.
     */
    public function toggleStatus($id)
    {
        $service = Service::findOrFail($id);
        $service->update([
            'is_active' => !$service->is_active,
            'updated_by' => Auth::id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status service berhasil diubah.',
            'is_active' => $service->is_active
        ]);
    }
}