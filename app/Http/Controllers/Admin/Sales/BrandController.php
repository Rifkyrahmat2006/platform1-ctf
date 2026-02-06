<?php

namespace App\Http\Controllers\Admin\Sales;

use App\Http\Controllers\Controller;
use App\Models\Sales\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public $active;
    public $route;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->active = 'Brand Produk';
        $this->route = 'sales.brand';
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $route = $this->route;

        $brands = Brand::orderBy('created_at', 'DESC')->get();
        return view('admin.sales.brand-index', compact('brands'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $route = $this->route;

        try {
            $validated = $request->validate([
                'name' => 'required|string|min:3|max:255|unique:tm_brands,name',
                'description' => 'nullable|string',
                'is_active' => 'nullable|in:0,1'
            ], [
                'name.required' => 'Nama Brand tidak boleh kosong',
                'name.min' => 'Nama Brand minimal 3 karakter',
                'name.max' => 'Nama Brand maksimal 255 karakter',
                'name.unique' => 'Nama Brand sudah ada',
            ]);

            // Convert is_active to boolean - '1' becomes true, '0' becomes false
            $validated['is_active'] = $request->input('is_active') == 1 ? true : false;

            Brand::create($validated);

            return redirect()->route($route . '.index')
                ->with('success', 'Brand berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menambahkan Brand: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Brand $brand)
    {
        return response()->json([
            'success' => true,
            'data' => $brand
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Brand $brand)
    {
        $route = $this->route;

        try {
            $validated = $request->validate([
                'name' => 'required|string|min:3|max:255|unique:tm_brands,name,' . $brand->id,
                'description' => 'nullable|string',
                'is_active' => 'nullable|boolean'
            ], [
                'name.required' => 'Nama Brand tidak boleh kosong',
                'name.min' => 'Nama Brand minimal 3 karakter',
                'name.max' => 'Nama Brand maksimal 255 karakter',
                'name.unique' => 'Nama Brand sudah ada',
            ]);

            $validated['is_active'] = $request->has('is_active') ? true : false;

            $brand->update($validated);

            return redirect()->route($route . '.index')
                ->with('success', 'Brand berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memperbarui brand: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Brand $brand)
    {
        $route = $this->route;

        try {
            $brandName = $brand->name;
            $brand->delete();

            return redirect()->route($route . '.index')
                ->with('success', 'Brand ' . $brandName . ' berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus Brand: ' . $e->getMessage());
        }
    }
}
