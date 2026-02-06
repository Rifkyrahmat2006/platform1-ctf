<?php

namespace App\Models\CRM;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Lead extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'crm_leads';

    const CATEGORY_HOT = 'hot';
    const CATEGORY_COLD = 'cold';

    const STATUS_NEW = 'new';
    const STATUS_CONTACTED = 'contacted';
    const STATUS_QUALIFIED = 'qualified';
    const STATUS_PROPOSAL = 'proposal';
    const STATUS_NEGOTIATION = 'negotiation';
    const STATUS_CONVERTED = 'converted';
    const STATUS_LOST = 'lost';

    const CATEGORIES = [
        self::CATEGORY_HOT => 'Hot Lead',
        self::CATEGORY_COLD => 'Cold Lead',
    ];

    const STATUSES = [
        self::STATUS_NEW => 'Baru',
        self::STATUS_CONTACTED => 'Sudah Dihubungi',
        self::STATUS_QUALIFIED => 'Qualified',
        self::STATUS_PROPOSAL => 'Proposal Sent',
        self::STATUS_NEGOTIATION => 'Negosiasi',
        self::STATUS_CONVERTED => 'Converted to Client',
        self::STATUS_LOST => 'Lost',
    ];

    const STATUS_COLORS = [
        self::STATUS_NEW => 'secondary',
        self::STATUS_CONTACTED => 'info',
        self::STATUS_QUALIFIED => 'primary',
        self::STATUS_PROPOSAL => 'warning',
        self::STATUS_NEGOTIATION => 'purple',
        self::STATUS_CONVERTED => 'success',
        self::STATUS_LOST => 'danger',
    ];

    protected $fillable = [
        'name',
        'company',
        'email',
        'whatsapp_number',
        'category',
        'status',
        'source',
        'address',
        'notes',
        'converted_to_client_id',
        'converted_at',
        'assigned_to',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'converted_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected $appends = [
        'whatsapp_url',
        'category_label',
        'status_label',
        'status_color',
        'is_hot',
        'is_converted',
    ];

    // ==================== RELATIONSHIPS ====================

    public function convertedToClient(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'converted_to_client_id');
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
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

    public function getWhatsappUrlAttribute(): string
    {
        $number = preg_replace('/[^0-9]/', '', $this->whatsapp_number);
        if (substr($number, 0, 1) === '0') {
            $number = '62' . substr($number, 1);
        }
        return 'https://wa.me/' . $number;
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        return self::STATUS_COLORS[$this->status] ?? 'secondary';
    }

    public function getIsHotAttribute(): bool
    {
        return $this->category === self::CATEGORY_HOT;
    }

    public function getIsConvertedAttribute(): bool
    {
        return $this->status === self::STATUS_CONVERTED && $this->converted_to_client_id !== null;
    }

    // ==================== SCOPES ====================

    public function scopeHot($query)
    {
        return $query->where('category', self::CATEGORY_HOT);
    }

    public function scopeCold($query)
    {
        return $query->where('category', self::CATEGORY_COLD);
    }

    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeNotConverted($query)
    {
        return $query->where('status', '!=', self::STATUS_CONVERTED);
    }

    public function scopeConverted($query)
    {
        return $query->where('status', self::STATUS_CONVERTED);
    }

    public function scopeAssignedTo($query, int $userId)
    {
        return $query->where('assigned_to', $userId);
    }

    public function scopeSearch($query, string $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', '%' . $search . '%')
              ->orWhere('company', 'like', '%' . $search . '%')
              ->orWhere('email', 'like', '%' . $search . '%')
              ->orWhere('whatsapp_number', 'like', '%' . $search . '%');
        });
    }

    // ==================== METHODS ====================

    public function convertToClient(array $clientData = []): Client
    {
        // Create client from lead data
        $client = Client::create(array_merge([
            'name' => $this->name,
            'company' => $this->company,
            'email' => $this->email,
            'whatsapp_number' => $this->whatsapp_number,
            'address' => $this->address,
            'notes' => $this->notes,
            'relationship_started_at' => now(),
            'created_by' => auth()->id(),
        ], $clientData));

        // Update lead status
        $this->update([
            'status' => self::STATUS_CONVERTED,
            'converted_to_client_id' => $client->id,
            'converted_at' => now(),
            'updated_by' => auth()->id(),
        ]);

        return $client;
    }

    public static function getStatsByCategory(): array
    {
        return [
            'hot' => self::hot()->notConverted()->count(),
            'cold' => self::cold()->notConverted()->count(),
            'total' => self::notConverted()->count(),
            'converted' => self::converted()->count(),
        ];
    }

    public static function getStatsByStatus(): array
    {
        $stats = [];
        foreach (self::STATUSES as $status => $label) {
            $stats[$status] = self::where('status', $status)->count();
        }
        return $stats;
    }
}