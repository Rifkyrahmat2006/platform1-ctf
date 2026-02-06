<?php

namespace App\Models\Sales;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LicenseType extends Model
{
    use HasFactory;

    protected $table = 'tm_licenses_type';

    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get all product licenses with this type
     */
    public function productLicenses(): HasMany
    {
        return $this->hasMany(ProductLicense::class, 'license_type_id');
    }

    /**
     * Scope: Only active license types
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get predefined license types
     */
    public static function getPredefinedTypes(): array
    {
        return [
            'perpetual',
            'subscription',
            'seat-based',
            'usage-based',
        ];
    }
}
