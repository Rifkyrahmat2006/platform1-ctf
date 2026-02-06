<?php

namespace App\Models\CRM;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'crm_projects';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'client_id',
        'service_id',
        'name',
        'category',
        'description',
        'budget',
        'start_date',
        'end_date',
        'status',
        'notes',
        'project_output',
        'output_url',
        'completed_at',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'completed_at' => 'date',
        'budget' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Project status options.
     */
    const STATUS_PIPELINE = 'pipeline';
    const STATUS_RUNNING = 'running';
    const STATUS_DONE = 'done';
    const STATUS_CANCELLED = 'cancelled';

    /**
     * Get all status options.
     */
    public static function getStatusOptions(): array
    {
        return [
            self::STATUS_PIPELINE => 'Pipeline',
            self::STATUS_RUNNING => 'Running',
            self::STATUS_DONE => 'Done',
            self::STATUS_CANCELLED => 'Cancelled',
        ];
    }

    /**
     * Get status badge color.
     */
    public static function getStatusBadgeClass(string $status): string
    {
        return match ($status) {
            self::STATUS_PIPELINE => 'badge-info',
            self::STATUS_RUNNING => 'badge-primary',
            self::STATUS_DONE => 'badge-success',
            self::STATUS_CANCELLED => 'badge-danger',
            default => 'badge-secondary',
        };
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        // Auto-set created_by and updated_by
        static::creating(function ($model) {
            if (auth()->check()) {
                $model->created_by = auth()->id();
                $model->updated_by = auth()->id();
            }
        });

        static::updating(function ($model) {
            if (auth()->check()) {
                $model->updated_by = auth()->id();
            }

            // Auto-set completed_at when status changes to done
            if ($model->isDirty('status')) {
                if ($model->status === self::STATUS_DONE && !$model->completed_at) {
                    $model->completed_at = now();
                } elseif ($model->status !== self::STATUS_DONE) {
                    $model->completed_at = null;
                }
            }
        });

        static::updated(function ($model) {
            // Auto-generate SPK when status changes from pipeline to running
            if ($model->isDirty('status')) {
                $originalStatus = $model->getOriginal('status');
                $newStatus = $model->status;
                
                if ($originalStatus === self::STATUS_PIPELINE && $newStatus === self::STATUS_RUNNING) {
                    // Generate SPK for all PICs
                    $spkService = app(\App\Services\SpkGeneratorService::class);
                    $spkService->generateSpkForProject($model);
                }
            }
        });

        // Update client's relationship_started_at after creating project
        static::created(function ($model) {
            $model->client->updateRelationshipStartDate();
        });

        // Update client's relationship_started_at after deleting project
        static::deleted(function ($model) {
            $model->client->updateRelationshipStartDate();
        });
    }

    // ==================== RELATIONSHIPS ====================

    /**
     * Get the client that owns the project.
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    /**
     * Get the service for this project.
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    /**
     * Get the documents for this project.
     */
    public function documents(): HasMany
    {
        return $this->hasMany(ProjectDocument::class, 'project_id');
    }

    /**
     * Get contract documents only.
     */
    public function contracts(): HasMany
    {
        return $this->hasMany(ProjectDocument::class, 'project_id')
            ->where('document_type', 'contract');
    }

    /**
     * Get the PICs for this project.
     */
    public function pics(): HasMany
    {
        return $this->hasMany(ProjectPic::class, 'project_id')->orderBy('order');
    }

    /**
     * Get PICs with their positions loaded
     */
    public function picsWithPosition(): HasMany
    {
        return $this->hasMany(ProjectPic::class, 'project_id')
                    ->with('position')
                    ->orderBy('order');
    }
    
    /**
     * Get the user who created this project.
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated this project.
     */
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // ==================== SCOPES ====================

    /**
     * Scope: Filter by status.
     */
    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope: Pipeline projects.
     */
    public function scopePipeline($query)
    {
        return $query->where('status', self::STATUS_PIPELINE);
    }

    /**
     * Scope: Running projects.
     */
    public function scopeRunning($query)
    {
        return $query->where('status', self::STATUS_RUNNING);
    }

    /**
     * Scope: Completed projects.
     */
    public function scopeDone($query)
    {
        return $query->where('status', self::STATUS_DONE);
    }

    /**
     * Scope: Cancelled projects.
     */
    public function scopeCancelled($query)
    {
        return $query->where('status', self::STATUS_CANCELLED);
    }

    /**
     * Scope: Search by name or category.
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('category', 'like', "%{$search}%")
              ->orWhereHas('client', function ($clientQ) use ($search) {
                  $clientQ->where('name', 'like', "%{$search}%")
                          ->orWhere('company', 'like', "%{$search}%");
              });
        });
    }

    /**
     * Scope: Filter by category.
     */
    public function scopeCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope: Filter by date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('start_date', [$startDate, $endDate]);
    }

    // ==================== ACCESSORS ====================

    /**
     * Check if project has output.
     */
    public function getHasOutputAttribute(): bool
    {
        return !empty($this->project_output) || !empty($this->output_url);
    }

    /**
     * Get formatted output URL (ensure it has http/https).
     */
    public function getFormattedOutputUrlAttribute(): ?string
    {
        if (empty($this->output_url)) {
            return null;
        }

        $url = $this->output_url;
        if (!preg_match('/^https?:\/\//', $url)) {
            $url = 'https://' . $url;
        }

        return $url;
    }

    /**
     * Get formatted budget.
     */
    public function getFormattedBudgetAttribute(): string
    {
        if (!$this->budget) {
            return '-';
        }

        return 'Rp ' . number_format($this->budget, 0, ',', '.');
    }

    /**
     * Get project duration in days.
     */
    public function getDurationDaysAttribute(): ?int
    {
        if (!$this->end_date) {
            return null;
        }

        return $this->start_date->diffInDays($this->end_date);
    }

    /**
     * Get human readable duration.
     */
    public function getDurationAttribute(): ?string
    {
        if (!$this->end_date) {
            return 'Ongoing';
        }

        $days = $this->duration_days;
        
        if ($days < 7) {
            return $days . ' hari';
        } elseif ($days < 30) {
            return ceil($days / 7) . ' minggu';
        } else {
            return ceil($days / 30) . ' bulan';
        }
    }

    /**
     * Get status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return self::getStatusOptions()[$this->status] ?? $this->status;
    }

    /**
     * Get status badge HTML.
     */
    public function getStatusBadgeAttribute(): string
    {
        $class = self::getStatusBadgeClass($this->status);
        return "<span class=\"badge {$class}\">{$this->status_label}</span>";
    }

    /**
     * Check if project is overdue.
     */
    public function getIsOverdueAttribute(): bool
    {
        if ($this->status === self::STATUS_DONE || $this->status === self::STATUS_CANCELLED) {
            return false;
        }

        if (!$this->end_date) {
            return false;
        }

        return $this->end_date->isPast();
    }

    /**
     * Check if project has any PIC
     */
    public function getHasPicAttribute(): bool
    {
        return $this->pics()->count() > 0;
    }

    /**
     * Count number of PICs
     */
    public function getPicCountAttribute(): int
    {
        return $this->pics()->count();
    }

    /**
     * Check if all PICs have SPK generated
     */
    public function getAllSpkGeneratedAttribute(): bool
    {
        $pics = $this->pics;
        
        if ($pics->isEmpty()) {
            return false;
        }
        
        foreach ($pics as $pic) {
            if (!$pic->spk_generated || empty($pic->spk_file_path)) {
                return false;
            }
        }
        
        return true;
    }

    /**
     * Get PICs without SPK
     */
    public function getPicsWithoutSpkAttribute(): int
    {
        return $this->pics()->where('spk_generated', false)->count();
    }
}