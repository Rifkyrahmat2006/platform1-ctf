<?php

namespace App\Models\Sales;

use App\Models\Sales\SalesOrderItem;
use App\Models\Sales\Brand;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $table = 'tm_products';

    protected $fillable = [
        'product_code',
        'name',
        'slug',
        'description',
        'image',
        'category_id',
        'brand_id',
        'version_label',
        'technology_stack',
        'dependencies',
        'is_active',
    ];

    protected $casts = [
        'technology_stack' => 'array',
        'dependencies' => 'array',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the category this product belongs to
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

    /**
     * Get the brand this product belongs to
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    /**
     * Get all licenses for this product
     */
    public function licenses(): HasMany
    {
        return $this->hasMany(ProductLicense::class, 'product_id');
    }

    /**
     * Get all documentation for this product
     */
    public function documentation(): HasMany
    {
        return $this->hasMany(ProductDocumentation::class, 'product_id');
    }

    /**
     * Scope: Only active products
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Filter by category
     */
    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    /**
     * Scope: Filter by category
     */
    public function scopeByBrand($query, $brandId)
    {
        return $query->where('brand_id', $brandId);
    }

    /**
     * Generate a unique product code
     */
    public static function generateProductCode($categorySlug): string
    {
        $prefix = strtoupper(substr($categorySlug, 0, 3));
        $count = self::where('product_code', 'like', $prefix . '%')->count();
        return $prefix . '-' . str_pad($count + 1, 5, '0', STR_PAD_LEFT);
    }
}
