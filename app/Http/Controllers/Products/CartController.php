<?php

namespace App\Http\Controllers\Products;

use App\Http\Controllers\Controller;
use App\Models\Sales\Product;
use App\Models\Sales\ProductLicense;
use App\Models\Sales\SalesOrder;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Show the buy form for a product.
     */
    public function buyForm($productSlug)
    {
        $product = Product::where('slug', $productSlug)
            ->where('is_active', true)
            ->with('licenses.licenseType')
            ->firstOrFail();

        $licenses = $product->licenses()->where('is_active', true)->get();

        return view('sales.product-form', compact('product', 'licenses'));
    }

    /**
     * Store the order to database.
     */
    public function storeOrder(Request $request)
    {
        try {
            $validated = $request->validate([
                'product_id' => 'required|exists:tm_products,id',
                'license_id' => 'required|exists:tm_product_licenses,id',
                'customer_name' => 'required|string|min:3|max:255',
                'customer_email' => 'required|email|max:255',
                'customer_phone' => 'required|string|max:20',
                'customer_company' => 'nullable|string|max:255',
                'notes' => 'nullable|string|max:1000',
                'agree_terms' => 'required|accepted',
            ], [
                'product_id.required' => 'Produk harus dipilih',
                'product_id.exists' => 'Produk tidak ditemukan',
                'license_id.required' => 'Lisensi harus dipilih',
                'license_id.exists' => 'Lisensi tidak ditemukan',
                'customer_name.required' => 'Nama pelanggan harus diisi',
                'customer_name.min' => 'Nama minimal 3 karakter',
                'customer_email.required' => 'Email harus diisi',
                'customer_email.email' => 'Email tidak valid',
                'customer_phone.required' => 'Nomor telepon harus diisi',
                'customer_phone.max' => 'Nomor telepon maksimal 20 karakter',
                'customer_company.max' => 'Nama perusahaan maksimal 255 karakter',
                'notes.max' => 'Catatan maksimal 1000 karakter',
                'agree_terms.required' => 'Anda harus menyetujui syarat dan ketentuan',
            ]);

            $product = Product::findOrFail($validated['product_id']);
            $license = ProductLicense::findOrFail($validated['license_id']);

            // Validate product and license belong together
            if ($license->product_id !== $product->id) {
                return redirect()->back()->with('error', 'Lisensi tidak sesuai dengan produk yang dipilih');
            }

            $unitPrice = $license->price ??= 0;

            // Calculate discount value
            $discountValue = 0;
            if ($license->discount) {
                // if ($discountType === 'percent') {
                    $discountValue = round($unitPrice * ($license->discount / 100), 2);
                // } else {
                    // $discountValue = min($license->discount, $unitPrice);
                // }
            }

            $lineTotal = max($unitPrice - $discountValue, 0);

            // Generate order number
            $orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(uniqid());

            // Create sales order
            $order = SalesOrder::create([
                'order_number' => $orderNumber,
                'product_license_id' => $validated['license_id'],
                'customer_id' => auth()->id() ?? null,
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'] ?? null,
                'customer_company' => $validated['customer_company'] ?? null,
                'status' => 'pending',
                'subtotal' => $unitPrice,
                'discount_amount' => $discountValue,
                'tax_amount' => 0,
                'total_amount' => $lineTotal,
                'notes' => $validated['notes'] ?? null,
            ]);

            return redirect()
                ->route('homes.product-confirmation', ['orderNumber' => $order->order_number])
                ->with('success', 'Pesanan berhasil dibuat!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Show order confirmation details.
     */
    public function orderConfirmation($orderNumber)
    {
        $order = SalesOrder::with(['license.product.category', 'license.licenseType'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return view('sales.product-confirmation', compact('order'));
    }
}
