<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:tm_product_categories,id',
            'product_code' => 'nullable|string|unique:tm_products',
            'version_label' => 'nullable|string|max:50',
            'technology_stack' => 'nullable|array',
            'technology_stack.*' => 'string',
            'dependencies' => 'nullable|array',
            'dependencies.*' => 'integer|exists:tm_products,id',
            'is_active' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Product name is required',
            'category_id.required' => 'Product category is required',
        ];
    }
}
