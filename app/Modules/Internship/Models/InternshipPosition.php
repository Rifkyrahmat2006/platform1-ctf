<?php

namespace App\Modules\Internship\Models;

use App\Models\User;
use App\Modules\HR\Models\Department;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InternshipPosition extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'intern_positions';

    protected $fillable = [
        'code',
        'title',
        'department_id',
        'description',
        'requirements',
        'responsibilities',
        'qualifications',
        'skills_required',
        'duration_months',
        'available_slots',
        'filled_slots',
        'start_date',
        'end_date',
        'application_deadline',
        'status',
        'is_paid',
        'allowance_amount',
        'work_location',
        'work_type',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'application_deadline' => 'date',
        'is_paid' => 'boolean',
        'allowance_amount' => 'decimal:2',
        'duration_months' => 'integer',
        'available_slots' => 'integer',
        'filled_slots' => 'integer',
    ];

    /**
     * Get the department
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the creator
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get applications for this position
     */
    public function applications()
    {
        return $this->hasMany(InternshipApplication::class, 'position_id');
    }

    /**
     * Scope open positions
     */
    public function scopeOpen($query)
    {
        return $query->where('status', 'open')
                    ->where('application_deadline', '>=', now()->toDateString());
    }

    /**
     * Scope active positions
     */
    public function scopeActive($query)
    {
        return $query->whereIn('status', ['open', 'draft']);
    }

    /**
     * Check if position has available slots
     */
    public function hasAvailableSlots(): bool
    {
        return $this->filled_slots < $this->available_slots;
    }

    /**
     * Increment filled slots
     */
    public function incrementFilledSlots()
    {
        $this->increment('filled_slots');
        
        // Auto close if slots are full
        if ($this->filled_slots >= $this->available_slots) {
            $this->update(['status' => 'closed']);
        }
    }

    /**
     * Get remaining slots
     */
    public function getRemainingSlotsAttribute(): int
    {
        return max(0, $this->available_slots - $this->filled_slots);
    }

    /**
     * Check if deadline has passed
     */
    public function isDeadlinePassed(): bool
    {
        return $this->application_deadline < now()->toDateString();
    }
}
