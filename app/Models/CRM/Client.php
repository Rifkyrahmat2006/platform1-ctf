<?php

namespace App\Models\CRM;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Client extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'crm_clients';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'company',
        'email',
        'whatsapp_number',
        'pic_name',
        'pic_whatsapp_number',
        'pic_position',
        'address',
        'notes',
        'relationship_started_at',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'relationship_started_at' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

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
        });
    }

    // ==================== RELATIONSHIPS ====================

    /**
     * Get all projects for this client.
     */
    public function projects(): HasMany
    {
        return $this->hasMany(Project::class, 'client_id');
    }

    /**
     * Get all hampers records for this client.
     */
    public function hampers(): HasMany
    {
        return $this->hasMany(Hampers::class, 'client_id');
    }

    /**
     * Get hampers for a specific year.
     */
    public function hampersForYear(int $year): ?Hampers
    {
        return $this->hampers()->where('year', $year)->first();
    }

    /**
     * Get the user who created this client.
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated this client.
     */
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // ==================== SCOPES ====================

    /**
     * Scope: Active clients (had project in last 6 months).
     */
    public function scopeActive($query)
    {
        return $query->whereHas('projects', function ($q) {
            $q->where('start_date', '>=', now()->subMonths(6));
        });
    }

    /**
     * Scope: Dormant clients (no project in last 6 months).
     */
    public function scopeDormant($query)
    {
        return $query->where(function ($q) {
            $q->whereDoesntHave('projects')
              ->orWhereDoesntHave('projects', function ($subQ) {
                  $subQ->where('start_date', '>=', now()->subMonths(6));
              });
        });
    }

    /**
     * Scope: Search by name, company, or email.
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('company', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('whatsapp_number', 'like', "%{$search}%")
              ->orWhere('pic_name', 'like', "%{$search}%");
        });
    }

    // ==================== ACCESSORS ====================

    /**
     * Get formatted WhatsApp number for URL.
     */
    public function getWhatsappUrlAttribute(): string
    {
        return $this->formatWhatsappUrl($this->whatsapp_number);
    }

    /**
     * Get formatted PIC WhatsApp number for URL.
     */
    public function getPicWhatsappUrlAttribute(): ?string
    {
        if (!$this->pic_whatsapp_number) {
            return null;
        }
        return $this->formatWhatsappUrl($this->pic_whatsapp_number);
    }

    /**
     * Check if client has PIC.
     */
    public function getHasPicAttribute(): bool
    {
        return !empty($this->pic_name) && !empty($this->pic_whatsapp_number);
    }

    /**
     * Get total projects count.
     */
    public function getTotalProjectsAttribute(): int
    {
        return $this->projects()->count();
    }

    /**
     * Get completed projects count.
     */
    public function getCompletedProjectsAttribute(): int
    {
        return $this->projects()->where('status', 'done')->count();
    }

    /**
     * Get running projects count.
     */
    public function getRunningProjectsAttribute(): int
    {
        return $this->projects()->where('status', 'running')->count();
    }

    /**
     * Get relationship duration in human readable format.
     */
    public function getRelationshipDurationAttribute(): ?string
    {
        if (!$this->relationship_started_at) {
            return null;
        }

        return $this->relationship_started_at->diffForHumans(now(), true);
    }

    /**
     * Check if client is active (had project in last 6 months).
     */
    public function getIsActiveAttribute(): bool
    {
        return $this->projects()
            ->where('start_date', '>=', now()->subMonths(6))
            ->exists();
    }

    // ==================== METHODS ====================

    /**
     * Format phone number to WhatsApp URL.
     */
    protected function formatWhatsappUrl(string $number): string
    {
        // Remove non-numeric characters
        $number = preg_replace('/[^0-9]/', '', $number);
        
        // Convert leading 0 to 62 (Indonesia country code)
        if (str_starts_with($number, '0')) {
            $number = '62' . substr($number, 1);
        }
        
        return "https://wa.me/{$number}";
    }

    /**
     * Update relationship_started_at based on first project.
     */
    public function updateRelationshipStartDate(): void
    {
        $firstProject = $this->projects()->orderBy('start_date', 'asc')->first();
        
        if ($firstProject) {
            $this->update([
                'relationship_started_at' => $firstProject->start_date
            ]);
        }
    }

    /**
     * Generate WhatsApp URL with message for client.
     */
    public function generateWhatsappUrl(?string $message = null): string
    {
        $url = $this->whatsapp_url;
        
        if ($message) {
            $url .= '?text=' . rawurlencode($message);
        }
        
        return $url;
    }

    /**
     * Generate WhatsApp URL with message for PIC.
     */
    public function generatePicWhatsappUrl(?string $message = null): ?string
    {
        if (!$this->pic_whatsapp_url) {
            return null;
        }

        $url = $this->pic_whatsapp_url;
        
        if ($message) {
            $url .= '?text=' . rawurlencode($message);
        }
        
        return $url;
    }
}