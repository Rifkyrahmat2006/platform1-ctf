<?php

namespace App\Models\CRM;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Hampers extends Model
{
    use HasFactory;

    protected $table = 'crm_hampers';

    protected $fillable = [
        'client_id',
        'year',
        'status',
        'hampers_type',
        'tracking_number',
        'courier',
        'sent_at',
        'received_at',
        'delivery_address',
        'notes',
        'sent_by',
    ];

    protected $casts = [
        'year' => 'integer',
        'sent_at' => 'date',
        'received_at' => 'date',
    ];

    // ==================== CONSTANTS ====================
    
    const STATUS_PENDING = 'pending';
    const STATUS_PREPARING = 'preparing';
    const STATUS_SENT = 'sent';
    const STATUS_RECEIVED = 'received';
    const STATUS_RETURNED = 'returned';

    const STATUSES = [
        self::STATUS_PENDING => 'Belum Dikirim',
        self::STATUS_PREPARING => 'Sedang Dipersiapkan',
        self::STATUS_SENT => 'Sudah Dikirim',
        self::STATUS_RECEIVED => 'Sudah Diterima',
        self::STATUS_RETURNED => 'Dikembalikan',
    ];

    const STATUS_COLORS = [
        self::STATUS_PENDING => 'secondary',
        self::STATUS_PREPARING => 'info',
        self::STATUS_SENT => 'primary',
        self::STATUS_RECEIVED => 'success',
        self::STATUS_RETURNED => 'danger',
    ];

    // ==================== RELATIONSHIPS ====================

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function sentByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sent_by');
    }

    // ==================== SCOPES ====================

    public function scopeYear($query, $year)
    {
        return $query->where('year', $year);
    }

    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeSent($query)
    {
        return $query->whereIn('status', [self::STATUS_SENT, self::STATUS_RECEIVED]);
    }

    public function scopeNotSent($query)
    {
        return $query->whereIn('status', [self::STATUS_PENDING, self::STATUS_PREPARING]);
    }

    // ==================== ACCESSORS ====================

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        return self::STATUS_COLORS[$this->status] ?? 'secondary';
    }

    public function getIsSentAttribute(): bool
    {
        return in_array($this->status, [self::STATUS_SENT, self::STATUS_RECEIVED]);
    }

    public function getIsReceivedAttribute(): bool
    {
        return $this->status === self::STATUS_RECEIVED;
    }

    public function getTrackingUrlAttribute(): ?string
    {
        if (!$this->tracking_number || !$this->courier) {
            return null;
        }

        // URL tracking berdasarkan kurir
        $trackingUrls = [
            'jne' => 'https://www.jne.co.id/id/tracking/trace',
            'jnt' => 'https://www.jet.co.id/track',
            'sicepat' => 'https://www.sicepat.com/checkAwb',
            'anteraja' => 'https://anteraja.id/tracking',
            'pos' => 'https://www.posindonesia.co.id/id/tracking',
        ];

        $courierLower = strtolower($this->courier);
        return $trackingUrls[$courierLower] ?? null;
    }

    // ==================== STATIC METHODS ====================

    /**
     * Get statistics for a specific year
     */
    public static function getYearStats(int $year): array
    {
        $stats = self::year($year)
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $total = array_sum($stats);
        
        return [
            'total' => $total,
            'pending' => $stats[self::STATUS_PENDING] ?? 0,
            'preparing' => $stats[self::STATUS_PREPARING] ?? 0,
            'sent' => $stats[self::STATUS_SENT] ?? 0,
            'received' => $stats[self::STATUS_RECEIVED] ?? 0,
            'returned' => $stats[self::STATUS_RETURNED] ?? 0,
            'completed' => ($stats[self::STATUS_SENT] ?? 0) + ($stats[self::STATUS_RECEIVED] ?? 0),
            'progress_percentage' => $total > 0 
                ? round((($stats[self::STATUS_SENT] ?? 0) + ($stats[self::STATUS_RECEIVED] ?? 0)) / $total * 100) 
                : 0,
        ];
    }

    /**
     * Initialize hampers records for all clients for a specific year
     */
    public static function initializeForYear(int $year): int
    {
        $clients = Client::whereDoesntHave('hampers', function ($q) use ($year) {
            $q->where('year', $year);
        })->get();

        $count = 0;
        foreach ($clients as $client) {
            self::create([
                'client_id' => $client->id,
                'year' => $year,
                'status' => self::STATUS_PENDING,
                'delivery_address' => $client->address, // Copy dari alamat client
            ]);
            $count++;
        }

        return $count;
    }
}