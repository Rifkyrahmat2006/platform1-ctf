<?php

namespace App\Http\Controllers\Admin\Sales;

use App\Http\Controllers\Controller;
use App\Models\Sales\Product;
use App\Models\Sales\ProductLicense;
use App\Models\Sales\LicenseType;
use Illuminate\Http\Request;

class ProductLicenseController extends Controller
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
        $this->route = 'sales.licenses';
    }

    /**
     * Display a listing of product licenses.
     */
    public function index()
    {
        $route = $this->route;
        $data = ProductLicense::with('product', 'licenseType')->orderBy('created_at', 'desc')->get();
        $products = Product::where('is_active', true)->orderBy('name')->get();
        $licenseTypes = LicenseType::orderBy('name')->get();

        return view('admin.sales.licenses-index', compact('data', 'products', 'licenseTypes'));
    }

    /**
     * Display the create form.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        // Use the same form view as edit, with a new instance
        $products = Product::where('is_active', 1)->orderBy('name')->get();
        $licenseTypes = LicenseType::orderBy('name')->where('is_active', 1)->get();
        $license = new ProductLicense();
        $active = $this->active;
        $route = $this->route;

        return view('admin.sales.licenses-form', compact('license', 'products', 'licenseTypes', 'active', 'route'));
    }


    /**
     * Store a newly created product license in storage.
     */
    public function store(Request $request)
    {
        $route = $this->route;
        try {
            $rules = [
                'product_id' => 'required|exists:tm_products,id',
                'license_type_id' => 'required|exists:tm_licenses_type,id',
                'price' => 'nullable|numeric|min:0|max:999999999.99',
                'trial_duration' => 'nullable|integer|min:0',
                'discount' => 'nullable|integer|min:0|max:100',
                'seat_limit' => 'nullable|integer|min:1',
                'usage_limit' => 'nullable|integer|min:1',
                'terms_and_conditions' => 'nullable|string|max:2000',
                'is_active' => 'nullable|boolean',
            ];

            $messages = [
                'product_id.required' => 'Produk harus dipilih',
                'product_id.exists' => 'Produk tidak ditemukan',
                'license_type_id.required' => 'Tipe lisensi harus dipilih',
                'license_type_id.exists' => 'Tipe lisensi tidak ditemukan',
                'price.numeric' => 'Harga harus berupa angka',
                'trial_duration.integer' => 'Durasi trial harus berupa angka',
                'discount.integer' => 'Diskon harus berupa angka',
            ];

            $request->validate($rules, $messages);

            // Prevent duplicate combination
            $existing = ProductLicense::where('product_id', $request->product_id)
                ->where('license_type_id', $request->license_type_id)
                ->first();

            if ($existing) {
                return redirect()->back()
                    ->with('error', 'Kombinasi produk dan tipe lisensi ini sudah ada');
            }

            ProductLicense::create([
                'product_id' => $request->product_id,
                'license_type_id' => $request->license_type_id,
                'price' => $request->price ? (float)$request->price : null,
                'trial_duration' => $request->trial_duration,
                'discount' => $request->discount,
                'seat_limit' => $request->seat_limit,
                'usage_limit' => $request->usage_limit,
                'terms_and_conditions' => $request->terms_and_conditions,
                'is_active' => (bool)$request->is_active,
            ]);

            return redirect()->route($route . '.index')
                ->with('success', 'Lisensi produk berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan lisensi produk: ' . $e->getMessage());
        }
    }

    /**
     * Edit the specified product license.
     */
    public function edit($id)
    {
        $license = ProductLicense::with('product', 'licenseType')->findOrFail($id);
        $products = Product::where('is_active', 1)->orderBy('name')->get();
        $licenseTypes = LicenseType::orderBy('name')->get();
        $active = $this->active;
        $route = $this->route;

        // Check if request expects JSON (for modal editing)
        if (request()->expectsJson()) {
            return response()->json($license);
        }

        // Return edit form view
        return view('admin.sales.licenses-form', compact('license', 'products', 'licenseTypes', 'active', 'route'));
    }

    /**
     * Show: return JSON for detail modal.
     */
    public function show($id)
    {
        $license = ProductLicense::with('product', 'licenseType')->findOrFail($id);
        if (request()->expectsJson()) {
            return response()->json($license);
        }
        // Fallback: redirect to edit view
        return redirect()->route($this->route . '.edit', $id);
    }

    /**
     * Update the specified product license in storage.
     */
    public function update(Request $request, $id)
    {
        $route = $this->route;
        try {
            $license = ProductLicense::findOrFail($id);

            $rules = [
                'product_id' => 'required|exists:tm_products,id',
                'license_type_id' => 'required|exists:tm_licenses_type,id',
                'price' => 'nullable|numeric|min:0|max:999999999.99',
                'trial_duration' => 'nullable|integer|min:0',
                'discount' => 'nullable|integer|min:0|max:100',
                'seat_limit' => 'nullable|integer|min:1',
                'usage_limit' => 'nullable|integer|min:1',
                'terms_and_conditions' => 'nullable|string|max:2000',
                'is_active' => 'nullable|boolean',
            ];

            $messages = [
                'product_id.required' => 'Produk harus dipilih',
                'product_id.exists' => 'Produk tidak ditemukan',
                'license_type_id.required' => 'Tipe lisensi harus dipilih',
                'license_type_id.exists' => 'Tipe lisensi tidak ditemukan',
            ];

            $request->validate($rules, $messages);

            $license->update([
                'product_id' => $request->product_id,
                'license_type_id' => $request->license_type_id,
                'price' => $request->price ? (float)$request->price : null,
                'trial_duration' => $request->trial_duration,
                'discount' => $request->discount,
                'seat_limit' => $request->seat_limit,
                'usage_limit' => $request->usage_limit,
                'terms_and_conditions' => $request->terms_and_conditions,
                'is_active' => (bool)$request->is_active,
            ]);

            return redirect()->route($route . '.index')
                ->with('success', 'Lisensi produk berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memperbarui lisensi produk: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified product license from storage.
     */
    public function destroy($id)
    {
        $route = $this->route;
        try {
            $license = ProductLicense::findOrFail($id);
            $product = $license->product->name ?? 'N/A';
            $licenseType = $license->licenseType->name ?? 'N/A';

            $license->delete();

            return redirect()->route($route . '.index')
                ->with('success', 'Lisensi "' . $licenseType . '" untuk produk "' . $product . '" berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus lisensi produk: ' . $e->getMessage());
        }
    }
}
