<?php

namespace App\Models\Rbac;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Module extends Model
{
    use HasFactory;

    protected $table = 'rbac_modules';

    protected $fillable = [
        'name',
        'slug',
        'icon',
        'description',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get all permissions for this module
     */
    public function permissions()
    {
        return $this->hasMany(Permission::class, 'module_id');
    }

    /**
     * Scope for active modules
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for ordered modules
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('name');
    }

    /**
     * Get permission count
     */
    public function getPermissionCountAttribute()
    {
        return $this->permissions()->count();
    }

    /**
     * Check if user has any permission in this module
     */
    public static function userHasAccessToModule($user, $moduleSlug)
    {
        $module = self::where('slug', $moduleSlug)->first();
        
        if (!$module) {
            return false;
        }

        // Get all permission names for this module
        $permissionNames = $module->permissions()->pluck('name')->toArray();
        
        if (empty($permissionNames)) {
            return false;
        }

        // Check if user has any of these permissions
        return $user->hasAnyPermission($permissionNames);
    }
}
