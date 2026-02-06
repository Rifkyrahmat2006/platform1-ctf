<?php

namespace App\Services\Product;

use App\Models\Sales\Product;
use App\Models\Sales\ProductCategory;
use Illuminate\Database\Eloquent\Collection;

class ProductService
{
    /**
     * Create a new product
     */
    public function create(array $data): Product
    {
        // Auto-generate product code if not provided
        if (empty($data['product_code'])) {
            $category = ProductCategory::find($data['category_id']);
            $data['product_code'] = Product::generateProductCode($category->slug);
        }

        // Generate slug if not provided
        if (empty($data['slug'])) {
            $data['slug'] = $this->generateSlug($data['name']);
        }

        return Product::create($data);
    }

    /**
     * Update an existing product
     */
    public function update(Product $product, array $data): Product
    {
        $product->update($data);
        return $product->refresh();
    }

    /**
     * Get all active products
     */
    public function getActiveProducts(): Collection
    {
        return Product::active()->with('category', 'licenses')->get();
    }

    /**
     * Get products by category
     */
    public function getProductsByCategory(int $categoryId): Collection
    {
        return Product::byCategory($categoryId)->with('licenses')->get();
    }

    /**
     * Get product with all relationships
     */
    public function getProductDetails(int $productId): ?Product
    {
        return Product::with([
            'category',
            'licenses.licenseType',
            'licenseKeys',
            'documentation',
            'addonComponents',
        ])->find($productId);
    }

    /**
     * Delete a product (soft or hard)
     */
    public function delete(Product $product): bool
    {
        // Check if there are active licenses for this product
        if ($product->licenseKeys()->where('is_activated', true)->exists()) {
            // Only deactivate instead of deleting
            return $product->update(['is_active' => false]);
        }

        // Safe to delete
        return $product->delete();
    }

    /**
     * Generate a unique slug
     */
    private function generateSlug(string $name): string
    {
        $slug = str_replace(' ', '-', strtolower($name));
        $slug = preg_replace('/[^a-z0-9-]/', '', $slug);

        $originalSlug = $slug;
        $count = 1;

        while (Product::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        return $slug;
    }

    /**
     * Get products with low inventory or expiring licenses
     */
    public function getProductsWithAlerts(): Collection
    {
        return Product::with('licenseKeys')
            ->get()
            ->filter(function ($product) {
                return $product->licenseKeys()->expiring()->count() > 0;
            });
    }
}
