<?php

namespace App\Models\DigitalMarketing;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContentType extends Model
{
    use HasFactory;

    protected $table = 'tref_content_types';

    protected $fillable = [
        'name',
        'icon',
        'color',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function contentPlans()
    {
        return $this->hasMany(ContentPlan::class, 'type_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }
}
