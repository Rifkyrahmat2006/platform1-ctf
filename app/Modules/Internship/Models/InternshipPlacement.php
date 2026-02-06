<?php

namespace App\Modules\Internship\Models;

use App\Models\User;
use App\Modules\HR\Models\Department;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InternshipPlacement extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'intern_placements';

    protected $fillable = [
        'application_id',
        'intern_id',
        'position_id',
        'department_id',
        'supervisor_id',
        'start_date',
        'end_date',
        'status',
        'completion_certificate_issued',
        'completion_certificate_number',
        'final_score',
        'recommendation_letter',
        'termination_date',
        'termination_reason',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'termination_date' => 'date',
        'final_score' => 'decimal:2',
        'completion_certificate_issued' => 'boolean',
        'recommendation_letter' => 'boolean',
    ];

    /**
     * Get the application
     */
    public function application()
    {
        return $this->belongsTo(InternshipApplication::class, 'application_id');
    }

    /**
     * Get the intern user
     */
    public function intern()
    {
        return $this->belongsTo(User::class, 'intern_id');
    }

    /**
     * Get the position
     */
    public function position()
    {
        return $this->belongsTo(InternshipPosition::class, 'position_id');
    }

    /**
     * Get the department
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the supervisor
     */
    public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    /**
     * Get attendances
     */
    public function attendances()
    {
        return $this->hasMany(InternAttendance::class, 'placement_id');
    }

    /**
     * Get tasks
     */
    public function tasks()
    {
        return $this->hasMany(InternTask::class, 'placement_id');
    }

    /**
     * Get logbooks
     */
    public function logbooks()
    {
        return $this->hasMany(InternLogbook::class, 'placement_id');
    }

    /**
     * Get evaluations
     */
    public function evaluations()
    {
        return $this->hasMany(InternEvaluation::class, 'placement_id');
    }

    /**
     * Get certificate
     */
    public function certificate()
    {
        return $this->hasOne(InternCertificate::class, 'placement_id');
    }

    /**
     * Scope active placements
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope completed placements
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Check if placement is active
     */
    public function isActive(): bool
    {
        return $this->status === 'active' && 
               $this->start_date <= now()->toDateString() &&
               $this->end_date >= now()->toDateString();
    }

    /**
     * Complete the placement
     */
    public function complete(float $finalScore = null)
    {
        $this->update([
            'status' => 'completed',
            'final_score' => $finalScore,
        ]);
    }

    /**
     * Terminate the placement
     */
    public function terminate(string $reason)
    {
        $this->update([
            'status' => 'terminated',
            'termination_date' => now()->toDateString(),
            'termination_reason' => $reason,
        ]);
    }

    /**
     * Calculate duration in days
     */
    public function getDurationDaysAttribute(): int
    {
        return $this->start_date->diffInDays($this->end_date);
    }

    /**
     * Calculate progress percentage
     */
    public function getProgressPercentageAttribute(): float
    {
        $total = $this->start_date->diffInDays($this->end_date);
        $elapsed = $this->start_date->diffInDays(now());
        
        return min(100, ($elapsed / $total) * 100);
    }
}
