<?php

namespace App\Modules\Internship\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InternLogbook extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'intern_logbooks';

    protected $fillable = [
        'placement_id',
        'intern_id',
        'log_date',
        'activity_description',
        'learning_outcome',
        'attachment_file',
        'status',
        'submitted_at',
        'reviewed_by',
        'reviewed_at',
        'feedback',
    ];

    protected $casts = [
        'log_date' => 'date',
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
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
     * Get the reviewer
     */
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Submit the logbook
     */
    public function submit()
    {
        $this->update([
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);
    }

    /**
     * Approve the logbook
     */
    public function approve(int $reviewerId, string $feedback = null)
    {
        $this->update([
            'status' => 'approved',
            'reviewed_by' => $reviewerId,
            'reviewed_at' => now(),
            'feedback' => $feedback,
        ]);
    }

    /**
     * Request revision
     */
    public function requestRevision(int $reviewerId, string $feedback)
    {
        $this->update([
            'status' => 'revision',
            'reviewed_by' => $reviewerId,
            'reviewed_at' => now(),
            'feedback' => $feedback,
        ]);
    }

    /**
     * Scope for specific date
     */
    public function scopeForDate($query, $date)
    {
        return $query->whereDate('log_date', $date);
    }

    /**
     * Scope for date range
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('log_date', [$startDate, $endDate]);
    }

    /**
     * Scope pending review
     */
    public function scopePendingReview($query)
    {
        return $query->where('status', 'submitted');
    }

    /**
     * Scope approved logbooks
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }
}
