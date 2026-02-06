<?php

namespace App\Modules\Internship\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InternEvaluation extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'intern_evaluations';

    protected $fillable = [
        'placement_id',
        'intern_id',
        'evaluator_id',
        'evaluation_type',
        'evaluation_period_start',
        'evaluation_period_end',
        'technical_skills_score',
        'soft_skills_score',
        'work_ethic_score',
        'communication_score',
        'teamwork_score',
        'initiative_score',
        'problem_solving_score',
        'attendance_score',
        'total_score',
        'grade',
        'strengths',
        'weaknesses',
        'recommendations',
        'comments',
        'status',
        'submitted_at',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'evaluation_period_start' => 'date',
        'evaluation_period_end' => 'date',
        'technical_skills_score' => 'decimal:2',
        'soft_skills_score' => 'decimal:2',
        'work_ethic_score' => 'decimal:2',
        'communication_score' => 'decimal:2',
        'teamwork_score' => 'decimal:2',
        'initiative_score' => 'decimal:2',
        'problem_solving_score' => 'decimal:2',
        'attendance_score' => 'decimal:2',
        'total_score' => 'decimal:2',
        'submitted_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($evaluation) {
            $evaluation->calculateTotalScore();
            $evaluation->calculateGrade();
        });
    }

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
     * Get the evaluator
     */
    public function evaluator()
    {
        return $this->belongsTo(User::class, 'evaluator_id');
    }

    /**
     * Get the approver
     */
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Calculate total score (average of all scores)
     */
    public function calculateTotalScore()
    {
        $scores = [
            $this->technical_skills_score,
            $this->soft_skills_score,
            $this->work_ethic_score,
            $this->communication_score,
            $this->teamwork_score,
            $this->initiative_score,
            $this->problem_solving_score,
            $this->attendance_score,
        ];

        $validScores = array_filter($scores, fn($score) => !is_null($score));
        
        if (count($validScores) > 0) {
            $this->total_score = array_sum($validScores) / count($validScores);
        }
    }

    /**
     * Calculate grade based on total score
     */
    public function calculateGrade()
    {
        if ($this->total_score === null) {
            return;
        }

        $grade = match(true) {
            $this->total_score >= 85 => 'A',
            $this->total_score >= 70 => 'B',
            $this->total_score >= 55 => 'C',
            $this->total_score >= 40 => 'D',
            default => 'E',
        };

        $this->grade = $grade;
    }

    /**
     * Submit the evaluation
     */
    public function submit()
    {
        $this->update([
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);
    }

    /**
     * Approve the evaluation
     */
    public function approve(int $approverId)
    {
        $this->update([
            'status' => 'approved',
            'approved_by' => $approverId,
            'approved_at' => now(),
        ]);
    }

    /**
     * Scope by evaluation type
     */
    public function scopeByType($query, string $type)
    {
        return $query->where('evaluation_type', $type);
    }

    /**
     * Scope final evaluations
     */
    public function scopeFinal($query)
    {
        return $query->where('evaluation_type', 'final');
    }

    /**
     * Get all scores as array
     */
    public function getScoresArrayAttribute(): array
    {
        return [
            'Technical Skills' => $this->technical_skills_score,
            'Soft Skills' => $this->soft_skills_score,
            'Work Ethic' => $this->work_ethic_score,
            'Communication' => $this->communication_score,
            'Teamwork' => $this->teamwork_score,
            'Initiative' => $this->initiative_score,
            'Problem Solving' => $this->problem_solving_score,
            'Attendance' => $this->attendance_score,
        ];
    }
}
