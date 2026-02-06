<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:tm_product_categories',
            'description' => 'nullable|string',
            'category_type' => 'required|in:ready_product,customizable_software,saas,addon',
            'is_active' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Category name is required',
            'name.unique' => 'This category name already exists',
            'category_type.required' => 'Category type is required',
            'category_type.in' => 'Invalid category type',
        ];
    }
}
