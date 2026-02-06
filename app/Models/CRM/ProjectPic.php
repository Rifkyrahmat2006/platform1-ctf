<?php

namespace App\Models\CRM;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ProjectPic extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'crm_project_pics';

    protected $fillable = [
        'project_id',
        'position_id',
        'name',
        'spk_number',
        'spk_sequence',
        'spk_file_path',
        'spk_date',
        'spk_generated',
        'order',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'spk_date' => 'date',
        'spk_generated' => 'boolean',
        'spk_sequence' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (auth()->check()) {
                $model->created_by = auth()->id();
                $model->updated_by = auth()->id();
            }
            
            // Auto set order if not provided
            if (empty($model->order)) {
                $maxOrder = static::where('project_id', $model->project_id)->max('order');
                $model->order = ($maxOrder ?? 0) + 1;
            }
        });

        static::updating(function ($model) {
            if (auth()->check()) {
                $model->updated_by = auth()->id();
            }
        });

        // Delete SPK file when PIC is deleted
        static::deleting(function ($model) {
            if ($model->spk_file_path && Storage::exists($model->spk_file_path)) {
                Storage::delete($model->spk_file_path);
            }
        });
    }

    // ==================== RELATIONSHIPS ====================

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(ProjectPosition::class, 'position_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // ==================== ACCESSORS ====================

    public function getSpkFileUrlAttribute(): ?string
    {
        if (!$this->spk_file_path) {
            return null;
        }

        return Storage::url($this->spk_file_path);
    }

    public function getPositionNameAttribute(): string
    {
        return $this->position->name ?? '-';
    }

    public function getPositionCodeAttribute(): string
    {
        return $this->position->code ?? '-';
    }

    // ==================== METHODS ====================

    /**
     * Get next SPK sequence number (global counter)
     */
    public static function getNextSpkSequence(): int
    {
        // Get max sequence from all PICs (including soft deleted)
        $maxSequence = static::withTrashed()->max('spk_sequence') ?? 0;
        return $maxSequence + 1;
    }

    /**
     * Generate SPK number based on format: LA-[urutan]/[service_number]/[ddmmyy]
     * Example: LA-001/LA-02220/071225
     * 
     * @param int|null $sequence Override sequence number (for regenerate)
     */
    public function generateSpkNumber(?int $sequence = null): string
    {
        $project = $this->project;
        
        // Get or generate sequence number
        if ($sequence === null) {
            $sequence = static::getNextSpkSequence();
            $this->spk_sequence = $sequence;
        }
        
        // Format sequence with leading zeros (3 digits)
        $sequenceStr = str_pad($sequence, 3, '0', STR_PAD_LEFT);
        
        // Get service_number from service table
        $serviceNumber = 'UNKNOWN'; // Default
        if ($project->service) {
            $serviceNumber = $project->service->service_number;
        } elseif ($project->category) {
            // If no service, use category as fallback
            $serviceNumber = strtoupper(substr($project->category, 0, 6));
        }
        
        // Get date in ddmmyy format
        $date = now()->format('dmy');
        
        return "LA-{$sequenceStr}/{$serviceNumber}/{$date}";
    }
}