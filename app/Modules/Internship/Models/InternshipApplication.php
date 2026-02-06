<?php

namespace App\Modules\Internship\Models;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InternshipApplication extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'intern_applications';

    protected $fillable = [
        'application_number',
        'position_id',
        'user_id',
        'full_name',
        'nickname',
        'email',
        'phone',
        'date_of_birth',
        'address',
        'education_level',
        'institution_name',
        'major',
        'gpa',
        'semester',
        'cv_file',
        'cover_letter_file',
        'transcript_file',
        'certificate_file',
        'portfolio_url',
        'cover_letter',
        'available_start_date',
        'status',
        'reviewed_by',
        'reviewed_at',
        'review_notes',
        'interview_date',
        'interview_notes',
        'accepted_at',
        'rejected_reason',
        'supervisor_id',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'available_start_date' => 'date',
        'gpa' => 'decimal:2',
        'reviewed_at' => 'datetime',
        'interview_date' => 'datetime',
        'accepted_at' => 'datetime',
    ];

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($application) {
            if (empty($application->application_number)) {
                $application->application_number = self::generateApplicationNumber();
            }
        });
    }

    /**
     * Generate unique application number
     */
    public static function generateApplicationNumber(): string
    {
        $date = now()->format('Ymd');
        $latest = self::whereDate('created_at', now()->toDateString())
                     ->orderBy('id', 'desc')
                     ->first();
        
        $sequence = $latest ? intval(substr($latest->application_number, -4)) + 1 : 1;
        
        return 'APP-' . $date . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Get the position
     */
    public function position()
    {
        return $this->belongsTo(InternshipPosition::class, 'position_id');
    }

    /**
     * Get the applicant (user)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the reviewer
     */
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Get the supervisor
     */
    public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    /**
     * Get the placement (if accepted)
     */
    public function placement()
    {
        return $this->hasOne(InternshipPlacement::class, 'application_id');
    }

    /**
     * Scope pending applications
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope accepted applications
     */
    public function scopeAccepted($query)
    {
        return $query->where('status', 'accepted');
    }

    /**
     * Scope rejected applications
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    /**
     * Accept application
     */
    public function accept(int $supervisorId)
    {
        // Update application status
        $this->update([
            'status' => 'accepted',
            'accepted_at' => now(),
            'supervisor_id' => $supervisorId,
        ]);

        // Create placement record
        $startDate = $this->available_start_date ? Carbon::parse($this->available_start_date)->toDateString() : now()->toDateString();
        $endDate = Carbon::createFromFormat('Y-m-d', $startDate)
                        ->addMonths($this->position->duration_months)
                        ->toDateString();

        InternshipPlacement::create([
            'application_id' => $this->id,
            'intern_id' => $this->user_id,
            'position_id' => $this->position_id,
            'department_id' => $this->position->department_id,
            'supervisor_id' => $supervisorId,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => 'active',
        ]);

        // Update position filled slots
        $this->position->incrementFilledSlots();
    }

    /**
     * Reject application
     */
    public function reject(string $reason)
    {
        $this->update([
            'status' => 'rejected',
            'rejected_reason' => $reason,
        ]);
    }

    /**
     * Get files as array
     */
    public function getFilesAttribute(): array
    {
        return [
            'cv' => $this->cv_file,
            'cover_letter' => $this->cover_letter_file,
            'transcript' => $this->transcript_file,
            'certificate' => $this->certificate_file,
        ];
    }
}
