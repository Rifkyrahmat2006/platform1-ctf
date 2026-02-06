<?php

namespace App\Modules\Internship\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InternTask extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'intern_tasks';

    protected $fillable = [
        'placement_id',
        'intern_id',
        'assigned_by',
        'title',
        'description',
        'priority',
        'due_date',
        'assigned_date',
        'status',
        'submission_date',
        'submission_file',
        'submission_notes',
        'feedback',
        'score',
        'reviewed_by',
        'reviewed_at',
        'completed_at',
    ];

    protected $casts = [
        'due_date' => 'date',
        'assigned_date' => 'date',
        'submission_date' => 'datetime',
        'reviewed_at' => 'datetime',
        'completed_at' => 'datetime',
        'score' => 'decimal:2',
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
     * Get the assigner
     */
    public function assigner()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    /**
     * Get the reviewer
     */
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Submit the task
     */
    public function submit(string $file = null, string $notes = null)
    {
        $this->update([
            'status' => 'submitted',
            'submission_date' => now(),
            'submission_file' => $file,
            'submission_notes' => $notes,
        ]);
    }

    /**
     * Request revision
     */
    public function requestRevision(string $feedback, int $reviewerId)
    {
        $this->update([
            'status' => 'revision',
            'feedback' => $feedback,
            'reviewed_by' => $reviewerId,
            'reviewed_at' => now(),
        ]);
    }

    /**
     * Complete the task
     */
    public function complete(float $score, string $feedback, int $reviewerId)
    {
        $this->update([
            'status' => 'completed',
            'score' => $score,
            'feedback' => $feedback,
            'reviewed_by' => $reviewerId,
            'reviewed_at' => now(),
            'completed_at' => now(),
        ]);
    }

    /**
     * Cancel the task
     */
    public function cancel()
    {
        $this->update(['status' => 'cancelled']);
    }

    /**
     * Check if task is overdue
     */
    public function isOverdue(): bool
    {
        return $this->due_date < now()->toDateString() && 
               !in_array($this->status, ['completed', 'cancelled']);
    }

    /**
     * Scope overdue tasks
     */
    public function scopeOverdue($query)
    {
        return $query->where('due_date', '<', now()->toDateString())
                    ->whereNotIn('status', ['completed', 'cancelled']);
    }

    /**
     * Scope pending review
     */
    public function scopePendingReview($query)
    {
        return $query->where('status', 'submitted');
    }

    /**
     * Scope active tasks
     */
    public function scopeActive($query)
    {
        return $query->whereIn('status', ['assigned', 'in-progress', 'submitted', 'revision']);
    }
}
