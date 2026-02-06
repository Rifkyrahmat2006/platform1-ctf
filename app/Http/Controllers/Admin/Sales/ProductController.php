<?php

namespace App\Http\Controllers\Admin\Sales;

use App\Http\Controllers\Controller;
use App\Models\Sales\Brand;
use App\Models\Sales\Product;
use App\Models\Sales\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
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
        $this->active = 'Produk';
        $this->route = 'sales.products';
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $data = Product::with('category')->orderBy('name')->get();

        $active = $this->active;
        $route = $this->route;

        return view('admin.sales.products-index', compact('data', 'active', 'route'));
    }

    /**
     * Display the create form.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $category = ProductCategory::where('is_active', 1)->get();
        $brand = Brand::where('is_active', 1)->get();

        $active = $this->active;
        $route = $this->route;

        return view('admin.sales.products-form', compact('category', 'brand', 'active', 'route'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $route = $this->route;

        try {
            $validated = $request->validate([
                'name' => 'required|string|min:3|max:255|unique:tm_products,name',
                'category_id' => 'required|exists:tm_product_categories,id',
                'brand_id' => 'required|exists:tm_brands,id',
                'description' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
                'technology_stack' => 'nullable|string',
                'dependencies' => 'nullable|string',
                'is_active' => 'nullable|in:0,1'
            ], [
                'name.required' => 'Nama produk tidak boleh kosong',
                'name.min' => 'Nama produk minimal 3 karakter',
                'name.max' => 'Nama produk maksimal 255 karakter',
                'name.unique' => 'Nama produk sudah ada',
                'category_id.required' => 'Kategori harus dipilih',
                'category_id.exists' => 'Kategori tidak valid',
                'brand_id.required' => 'Brand harus dipilih',
                'brand_id.exists' => 'Brand tidak valid',
                'image.image' => 'File harus berupa gambar',
                'image.mimes' => 'Format gambar harus jpeg, png, jpg, atau webp',
                'image.max' => 'Ukuran gambar maksimal 2MB',
            ]);

            // Generate product code
            $productCode = 'PRD-' . strtoupper(Str::random(8));
            $validated['product_code'] = $productCode;

            // Generate slug
            $validated['slug'] = Str::slug($validated['name']);

            // Handle image upload
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '_' . Str::slug($validated['name']) . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('uploads/products'), $imageName);
                $validated['image'] = 'uploads/products/' . $imageName;
            }

            // Convert technology_stack string to array
            if ($validated['technology_stack']) {
                $validated['technology_stack'] = array_map('trim', explode(',', $validated['technology_stack']));
                $validated['technology_stack'] = array_filter($validated['technology_stack']);
            } else {
                $validated['technology_stack'] = [];
            }

            // Convert dependencies string to array
            if ($validated['dependencies']) {
                $validated['dependencies'] = array_map('trim', explode(',', $validated['dependencies']));
                $validated['dependencies'] = array_filter($validated['dependencies']);
            } else {
                $validated['dependencies'] = [];
            }

            // Convert is_active to boolean
            $validated['is_active'] = $request->input('is_active') == 1 ? true : false;

            Product::create($validated);

            return redirect()->route($route . '.index')
                ->with('success', 'Produk berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menambahkan produk: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the edit form for the specified resource.
     */
    public function edit(Product $product)
    {
        $category = ProductCategory::where('is_active', 1)->get();
        $brand = Brand::where('is_active', 1)->get();

        $active = $this->active;
        $route = $this->route;

        return view('admin.sales.products-form', compact('product', 'category', 'brand', 'active', 'route'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $route = $this->route;

        try {
            $validated = $request->validate([
                'name' => 'required|string|min:3|max:255|unique:tm_products,name,' . $product->id,
                'category_id' => 'required|exists:tm_product_categories,id',
                'description' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
                'technology_stack' => 'nullable|string',
                'dependencies' => 'nullable|string',
                'is_active' => 'nullable|in:0,1'
            ], [
                'name.required' => 'Nama produk tidak boleh kosong',
                'name.min' => 'Nama produk minimal 3 karakter',
                'name.max' => 'Nama produk maksimal 255 karakter',
                'name.unique' => 'Nama produk sudah ada',
                'category_id.required' => 'Kategori harus dipilih',
                'category_id.exists' => 'Kategori tidak valid',
                'image.image' => 'File harus berupa gambar',
                'image.mimes' => 'Format gambar harus jpeg, png, jpg, atau webp',
                'image.max' => 'Ukuran gambar maksimal 2MB',
            ]);

            // Update slug if name changed
            $validated['slug'] = Str::slug($validated['name']);

            // Handle image upload
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($product->image && file_exists(public_path($product->image))) {
                    unlink(public_path($product->image));
                }
                
                $image = $request->file('image');
                $imageName = time() . '_' . Str::slug($validated['name']) . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('uploads/products'), $imageName);
                $validated['image'] = 'uploads/products/' . $imageName;
            }

            // Convert technology_stack string to array
            if ($validated['technology_stack']) {
                $validated['technology_stack'] = array_map('trim', explode(',', $validated['technology_stack']));
                $validated['technology_stack'] = array_filter($validated['technology_stack']);
            } else {
                $validated['technology_stack'] = [];
            }

            // Convert dependencies string to array
            if ($validated['dependencies']) {
                $validated['dependencies'] = array_map('trim', explode(',', $validated['dependencies']));
                $validated['dependencies'] = array_filter($validated['dependencies']);
            } else {
                $validated['dependencies'] = [];
            }

            // Convert is_active to boolean
            $validated['is_active'] = $request->input('is_active') == 1 ? true : false;

            $product->update($validated);

            return redirect()->route($route . '.index')
                ->with('success', 'Produk berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memperbarui produk: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $route = $this->route;

        try {
            $productName = $product->name;
            $product->delete();

            return redirect()->route($route . '.index')
                ->with('success', 'Produk ' . $productName . ' berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus produk: ' . $e->getMessage());
        }
    }

    public function listProducts(Request $request)
    {
        $categoryId = $request->query('category');

        $query = Product::where('is_active', true)->with('category');

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $products = $query->orderBy('name')->get();
        $categories = ProductCategory::where('is_active', true)
            ->withCount(['products as active_products_count' => function ($query) {
                $query->where('is_active', true);
            }])
            ->orderBy('name')
            ->get();
        $totalProducts = Product::where('is_active', true)->count();

        return view('sales.product-list', compact('products', 'categories', 'totalProducts'));
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)->where('is_active', true)->with('category')->firstOrFail();
        
        return view('sales.product-details', compact('product'));
    }
}
