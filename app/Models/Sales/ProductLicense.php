<?php

namespace App\Models\Sales;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductLicense extends Model
{
    use HasFactory;

    protected $table = 'tm_product_licenses';

    protected $fillable = [
        'product_id',
        'license_type_id',
        'price',
        'trial_duration',
        'discount',
        'seat_limit',
        'usage_limit',
        'terms_and_conditions',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the product this license belongs to
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    /**
     * Get the license type
     */
    public function licenseType(): BelongsTo
    {
        return $this->belongsTo(LicenseType::class, 'license_type_id');
    }

    /**
     * Scope: Only active licenses
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

}
