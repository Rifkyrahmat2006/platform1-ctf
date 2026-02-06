<?php

namespace App\Http\Controllers\Admin\Sales;

use App\Http\Controllers\Controller;
use App\Models\Sales\ProductCategory;
use Illuminate\Http\Request;

class ProductCategoryController extends Controller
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
        $this->active = 'Kategori Produk';
        $this->route = 'sales.categories';
    }

    /**
     * Display a indexing of the resource.
     */
    public function index()
    {
        $route = $this->route;

        $categories = ProductCategory::orderBy('created_at', 'DESC')->get();
        return view('admin.sales.categories-index', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $route = $this->route;

        try {
            $validated = $request->validate([
                'name' => 'required|string|min:3|max:255|unique:tm_product_categories,name',
                'description' => 'nullable|string',
                'is_active' => 'nullable|in:0,1'
            ], [
                'name.required' => 'Nama kategori tidak boleh kosong',
                'name.min' => 'Nama kategori minimal 3 karakter',
                'name.max' => 'Nama kategori maksimal 255 karakter',
                'name.unique' => 'Nama kategori sudah ada',
            ]);

            // Convert is_active to boolean - '1' becomes true, '0' becomes false
            $validated['is_active'] = $request->input('is_active') == 1 ? true : false;

            ProductCategory::create($validated);

            return redirect()->route($route . '.index')
                ->with('success', 'Kategori berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menambahkan kategori: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductCategory $category)
    {
        return response()->json([
            'success' => true,
            'data' => $category
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProductCategory $category)
    {
        $route = $this->route;

        try {
            $validated = $request->validate([
                'name' => 'required|string|min:3|max:255|unique:tm_product_categories,name,' . $category->id,
                'description' => 'nullable|string',
                'is_active' => 'nullable|boolean'
            ], [
                'name.required' => 'Nama kategori tidak boleh kosong',
                'name.min' => 'Nama kategori minimal 3 karakter',
                'name.max' => 'Nama kategori maksimal 255 karakter',
                'name.unique' => 'Nama kategori sudah ada',
            ]);

            $validated['is_active'] = $request->has('is_active') ? true : false;

            $category->update($validated);

            return redirect()->route($route . '.index')
                ->with('success', 'Kategori berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memperbarui kategori: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProductCategory $category)
    {
        $route = $this->route;

        try {
            $categoryName = $category->name;
            $category->delete();

            return redirect()->route($route . '.index')
                ->with('success', 'Kategori ' . $categoryName . ' berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus kategori: ' . $e->getMessage());
        }
    }
}
