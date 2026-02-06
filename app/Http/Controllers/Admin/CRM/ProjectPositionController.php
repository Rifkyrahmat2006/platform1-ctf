<?php

namespace App\Http\Controllers\Admin\CRM;

use App\Http\Controllers\Controller;
use App\Models\CRM\ProjectPosition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProjectPositionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $active = 'CRM Project Positions';
        
        $query = ProjectPosition::query();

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
        $allowedSorts = ['name', 'code', 'created_at'];
        
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        }

        $positions = $query->withCount('projectPics')->paginate(15)->withQueryString();

        // Stats
        $positionStats = [
            'total' => ProjectPosition::count(),
            'active' => ProjectPosition::where('is_active', true)->count(),
            'inactive' => ProjectPosition::where('is_active', false)->count(),
        ];

        return view('admin.CRM.positions.index', compact(
            'active',
            'positions',
            'positionStats'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $active = 'Tambah Position';
        return view('admin.CRM.positions.create', compact('active'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:crm_project_positions,code',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ], [
            'name.required' => 'Nama posisi harus diisi',
            'code.required' => 'Kode posisi harus diisi',
            'code.unique' => 'Kode posisi sudah digunakan',
            'code.max' => 'Kode posisi maksimal 10 karakter',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            ProjectPosition::create([
                'name' => $request->name,
                'code' => strtoupper($request->code),
                'description' => $request->description,
                'is_active' => $request->has('is_active') ? true : false,
            ]);

            return redirect()->route('crm.positions.index')
                ->with('success', 'Posisi berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $active = 'Detail Position';
        $position = ProjectPosition::with(['projectPics.project.client'])
            ->withCount('projectPics')
            ->findOrFail($id);

        return view('admin.CRM.positions.show', compact('active', 'position'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $active = 'Edit Position';
        $position = ProjectPosition::findOrFail($id);

        return view('admin.CRM.positions.edit', compact('active', 'position'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $position = ProjectPosition::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:crm_project_positions,code,' . $id,
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ], [
            'name.required' => 'Nama posisi harus diisi',
            'code.required' => 'Kode posisi harus diisi',
            'code.unique' => 'Kode posisi sudah digunakan',
            'code.max' => 'Kode posisi maksimal 10 karakter',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $position->update([
                'name' => $request->name,
                'code' => strtoupper($request->code),
                'description' => $request->description,
                'is_active' => $request->has('is_active') ? true : false,
            ]);

            return redirect()->route('crm.positions.index')
                ->with('success', 'Posisi berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $position = ProjectPosition::findOrFail($id);

            // Check if position is being used
            if ($position->projectPics()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Posisi tidak dapat dihapus karena masih digunakan pada ' . $position->projectPics()->count() . ' PIC'
                ], 400);
            }

            $position->delete();

            return response()->json([
                'success' => true,
                'message' => 'Posisi berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle active status
     */
    public function toggleStatus($id)
    {
        try {
            $position = ProjectPosition::findOrFail($id);
            $position->is_active = !$position->is_active;
            $position->save();

            return response()->json([
                'success' => true,
                'message' => 'Status berhasil diubah',
                'is_active' => $position->is_active
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}