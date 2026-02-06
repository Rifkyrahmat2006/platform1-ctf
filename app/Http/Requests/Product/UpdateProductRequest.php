<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'sometimes|required|exists:tm_product_categories,id',
            'version_label' => 'nullable|string|max:50',
            'technology_stack' => 'nullable|array',
            'technology_stack.*' => 'string',
            'dependencies' => 'nullable|array',
            'dependencies.*' => 'integer|exists:tm_products,id',
            'is_active' => 'boolean',
        ];
    }
}
