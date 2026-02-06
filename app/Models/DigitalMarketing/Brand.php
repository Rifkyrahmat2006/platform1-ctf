<?php

namespace App\Models\DigitalMarketing;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Brand extends Model
{
    use HasFactory;

    protected $table = 'tref_brands';

    protected $fillable = [
        'name',
        'logo',
        'color',
    ];

    /**
     * Get the logo URL
     */
    public function getLogoUrlAttribute()
    {
        if ($this->logo) {
            return asset('storage/brands/' . $this->logo);
        }
        return null;
    }

    /**
     * Generate slugified filename from brand name
     */
    public static function generateLogoFilename($name, $extension)
    {
        return Str::slug($name) . '.' . $extension;
    }

    }
