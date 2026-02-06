<?php

namespace App\Http\Controllers\Admin\Sales;

use App\Http\Controllers\Controller;
use App\Models\Sales\LicenseType;
use Illuminate\Http\Request;

class LicenseTypeController extends Controller
{
    private $active;
    private $route;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->active = 'Tipe Lisensi';
        $this->route = 'sales.licenses-type';
    }

    /**
     * Display a listing of license types.
     */
    public function index()
    {
        $route = $this->route;
        $data = LicenseType::orderBy('name')->get();

        return view('admin.sales.licenses-type', compact('data'));
    }

    /**
     * Store a newly created license type in storage.
     */
    public function store(Request $request)
    {
        $route = $this->route;

        try {
            $request->validate([
                'name' => 'required|string|min:3|max:100|unique:tm_licenses_type,name',
                'description' => 'nullable|string|max:500',
                'is_active' => 'nullable|boolean',
            ], [
                'name.required' => 'Nama tipe lisensi harus diisi',
                'name.min' => 'Nama tipe lisensi minimal 3 karakter',
                'name.max' => 'Nama tipe lisensi maksimal 100 karakter',
                'name.unique' => 'Nama tipe lisensi sudah ada',
                'description.max' => 'Deskripsi maksimal 500 karakter',
            ]);

            LicenseType::create([
                'name' => $request->name,
                'description' => $request->description,
                'is_active' => $request->has('is_active') ? true : false,
            ]);

            return redirect()->route($route . '.index')
                ->with('success', 'Tipe lisensi ' . $request->name . ' berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan tipe lisensi: ' . $e->getMessage());
        }
    }

    /**
     * Edit the specified license type.
     */
    public function edit($id)
    {
        $licenseType = LicenseType::findOrFail($id);

        return response()->json($licenseType);
    }

    /**
     * Update the specified license type in storage.
     */
    public function update(Request $request, $id)
    {
        $route = $this->route;
        try {
            $licenseType = LicenseType::findOrFail($id);

            $request->validate([
                'name' => 'required|string|min:3|max:100|unique:tm_licenses_type,name,' . $id,
                'description' => 'nullable|string|max:500',
                'is_active' => 'nullable|boolean',
            ], [
                'name.required' => 'Nama tipe lisensi harus diisi',
                'name.min' => 'Nama tipe lisensi minimal 3 karakter',
                'name.max' => 'Nama tipe lisensi maksimal 100 karakter',
                'name.unique' => 'Nama tipe lisensi sudah ada',
                'description.max' => 'Deskripsi maksimal 500 karakter',
            ]);

            $licenseType->update([
                'name' => $request->name,
                'description' => $request->description,
                'is_active' => $request->has('is_active') ? true : false,
            ]);

            return redirect()->route($route . '.index')
                ->with('success', 'Tipe lisensi ' . $request->name . ' berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memperbarui tipe lisensi: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified license type from storage.
     */
    public function destroy($id)
    {
        $route = $this->route;
        try {
            $licenseType = LicenseType::findOrFail($id);
            $name = $licenseType->name;

            // Check if license type is in use
            if ($licenseType->productLicenses()->count() > 0) {
                return redirect()->back()
                    ->with('error', 'Tidak dapat menghapus tipe lisensi "' . $name . '" karena masih digunakan oleh ' . $licenseType->productLicenses()->count() . ' lisensi produk');
            }

            $licenseType->delete();

            return redirect()->route($route . '.index')
                ->with('success', 'Tipe lisensi ' . $name . ' berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus tipe lisensi: ' . $e->getMessage());
        }
    }
}
