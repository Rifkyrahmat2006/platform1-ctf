<?php

namespace App\Models\DigitalMarketing;

use App\Models\User;
use Database\Factories\ContentPlanFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class ContentPlan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'content_plans';

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory()
    {
        return ContentPlanFactory::new();
    }

    protected $fillable = [
        'title',
        'channel_id',
        'type_id',
        'caption',
        'pillar_id',
        'brand_id',
        'status_id',
        'planned_post_date',
        'planned_post_time',
        'publish_date',
        'publish_time',
        'pic_id',
        'notes',
        'publish_proof_file',
        'publish_proof_link',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'planned_post_date' => 'date',
        'planned_post_time' => 'datetime:H:i',
        'publish_date' => 'date',
        'publish_time' => 'datetime:H:i',
    ];

    // Relationships
    public function channel()
    {
        return $this->belongsTo(Channel::class, 'channel_id');
    }

    public function type()
    {
        return $this->belongsTo(ContentType::class, 'type_id');
    }

    public function pillar()
    {
        return $this->belongsTo(ContentPillar::class, 'pillar_id');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    public function status()
    {
        return $this->belongsTo(ContentStatus::class, 'status_id');
    }

    public function pic()
    {
        return $this->belongsTo(User::class, 'pic_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function files()
    {
        return $this->hasMany(ContentPlanFile::class, 'content_plan_id')->orderBy('order');
    }

    // Accessors
    public function getFormattedPostDateAttribute()
    {
        return $this->planned_post_date ? $this->planned_post_date->format('d M Y') : '-';
    }

    public function getFormattedPostTimeAttribute()
    {
        return $this->planned_post_time ? Carbon::parse($this->planned_post_time)->format('H:i') : '-';
    }

    public function getFormattedDateTimeAttribute()
    {
        $date = $this->planned_post_date ? $this->planned_post_date->format('d M Y') : '';
        $time = $this->planned_post_time ? Carbon::parse($this->planned_post_time)->format('H:i') : '';
        return trim($date . ' ' . $time) ?: '-';
    }

    public function getStatusColorAttribute()
    {
        return $this->status ? $this->status->color : 'secondary';
    }

    public function getPillarColorAttribute()
    {
        return $this->pillar ? $this->pillar->color : 'secondary';
    }

    /**
     * Get human-readable overdue duration
     */
    public function getOverdueDurationAttribute()
    {
        if (!$this->planned_post_date) {
            return null;
        }

        $plannedDateTime = $this->planned_post_date->copy();
        if ($this->planned_post_time) {
            $time = Carbon::parse($this->planned_post_time);
            $plannedDateTime->setTime($time->hour, $time->minute);
        } else {
            $plannedDateTime->endOfDay();
        }

        $now = Carbon::now();
        
        if ($plannedDateTime >= $now) {
            return null;
        }

        $totalMinutes = $now->diffInMinutes($plannedDateTime);
        $totalHours = $now->diffInHours($plannedDateTime);
        $days = $now->diffInDays($plannedDateTime);
        
        if ($totalMinutes < 60) {
            // Less than 1 hour, show minutes
            return $totalMinutes . ' menit';
        } elseif ($totalHours < 24) {
            // Less than 1 day, show hours and minutes
            $hours = $totalHours;
            $minutes = $totalMinutes % 60;
            if ($minutes > 0) {
                return $hours . ' jam ' . $minutes . ' menit';
            }
            return $hours . ' jam';
        } else {
            // 1 day or more, show days and hours
            $remainingHours = $totalHours % 24;
            if ($remainingHours > 0) {
                return $days . ' hari ' . $remainingHours . ' jam';
            }
            return $days . ' hari';
        }
    }

    // Scopes
    public function scopeUpcoming($query)
    {
        return $query->where('planned_post_date', '>=', Carbon::today())
                     ->whereHas('status', function($q) {
                         $q->whereNotIn('name', ['Published', 'Overdue']);
                     })
                     ->orderBy('planned_post_date', 'asc')
                     ->orderBy('planned_post_time', 'asc');
    }

    public function scopeOverdue($query)
    {
        return $query->whereHas('status', function($q) {
                         $q->where('name', 'Overdue');
                     })
                     ->orderBy('planned_post_date', 'asc')
                     ->orderBy('planned_post_time', 'asc');
    }

    public function scopeByPic($query, $picId)
    {
        return $query->where('pic_id', $picId);
    }

    public function scopeByChannel($query, $channelId)
    {
        return $query->where('channel_id', $channelId);
    }

    public function scopeByStatus($query, $statusId)
    {
        return $query->where('status_id', $statusId);
    }

    public function scopeByPillar($query, $pillarId)
    {
        return $query->where('pillar_id', $pillarId);
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('planned_post_date', [$startDate, $endDate]);
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('planned_post_date', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek()
        ]);
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('planned_post_date', Carbon::now()->month)
                     ->whereYear('planned_post_date', Carbon::now()->year);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('title', 'like', '%' . $search . '%')
              ->orWhere('caption', 'like', '%' . $search . '%')
              ->orWhere('notes', 'like', '%' . $search . '%');
        });
    }
}
