<?php

namespace App\Models\DigitalMarketing;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContentPillar extends Model
{
    use HasFactory;

    protected $table = 'tref_content_pillars';

    protected $fillable = [
        'name',
        'color',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function contentPlans()
    {
        return $this->hasMany(ContentPlan::class, 'pillar_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }
}
