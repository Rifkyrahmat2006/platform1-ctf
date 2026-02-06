<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductLicenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id' => 'required|exists:tm_products,id|unique_with:tm_product_licenses,license_type_id',
            'license_type_id' => 'required|exists:tm_licenses_type,id',
            'price' => 'required|numeric|min:0',
            'subscription_price_monthly' => 'nullable|numeric|min:0',
            'subscription_price_yearly' => 'nullable|numeric|min:0',
            'one_time_price' => 'nullable|numeric|min:0',
            'seat_limit' => 'nullable|integer|min:1',
            'usage_limit' => 'nullable|integer|min:1',
            'terms_and_conditions' => 'nullable|string',
            'is_active' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.required' => 'Product is required',
            'product_id.unique_with' => 'This license type already exists for this product',
            'license_type_id.required' => 'License type is required',
            'price.required' => 'Price is required',
        ];
    }
}
