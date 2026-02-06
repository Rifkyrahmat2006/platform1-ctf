<?php

namespace App\Modules\Internship\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InternAttendance extends Model
{
    use HasFactory;

    protected $table = 'intern_attendances';

    protected $fillable = [
        'placement_id',
        'intern_id',
        'attendance_date',
        'check_in_time',
        'check_out_time',
        'work_hours',
        'status',
        'location',
        'checkout_location',
        'check_in_ip',
        'check_out_ip',
        'notes',
        'is_approved',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'attendance_date' => 'date',
        'work_hours' => 'decimal:2',
        'is_approved' => 'boolean',
        'approved_at' => 'datetime',
    ];

    /**
     * Get the placement
     */
    public function placement()
    {
        return $this->belongsTo(InternshipPlacement::class, 'placement_id');
    }

    /**
     * Get the intern
     */
    public function intern()
    {
        return $this->belongsTo(User::class, 'intern_id');
    }

    /**
     * Get the approver
     */
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Calculate work hours
     */
    public function calculateWorkHours()
    {
        if ($this->check_in_time && $this->check_out_time) {
            $checkIn = \Carbon\Carbon::parse($this->check_in_time);
            $checkOut = \Carbon\Carbon::parse($this->check_out_time);
            
            $this->work_hours = $checkOut->diffInHours($checkIn, true);
            $this->save();
        }
    }

    /**
     * Check in
     */
    public function checkIn(string $location = null, string $ip = null)
    {
        $this->update([
            'check_in_time' => now()->format('H:i:s'),
            'location' => $location,
            'check_in_ip' => $ip,
            'status' => 'present',
        ]);
    }

    /**
     * Check out
     */
    public function checkOut(string $ip = null)
    {
        $this->update([
            'check_out_time' => now()->format('H:i:s'),
            'check_out_ip' => $ip,
        ]);
        
        $this->calculateWorkHours();
    }

    /**
     * Approve attendance
     */
    public function approve(int $approverId)
    {
        $this->update([
            'is_approved' => true,
            'approved_by' => $approverId,
            'approved_at' => now(),
        ]);
    }

    /**
     * Scope for specific date
     */
    public function scopeForDate($query, $date)
    {
        return $query->whereDate('attendance_date', $date);
    }

    /**
     * Scope for date range
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('attendance_date', [$startDate, $endDate]);
    }

    /**
     * Scope present status
     */
    public function scopePresent($query)
    {
        return $query->whereIn('status', ['present', 'late']);
    }
}
