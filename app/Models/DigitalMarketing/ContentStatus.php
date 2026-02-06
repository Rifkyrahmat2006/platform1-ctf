<?php

namespace App\Models\DigitalMarketing;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContentStatus extends Model
{
    use HasFactory;

    protected $table = 'tref_content_statuses';

    protected $fillable = [
        'name',
        'color',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function contentPlans()
    {
        return $this->hasMany(ContentPlan::class, 'status_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc');
    }
}
