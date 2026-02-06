<?php

namespace App\Models\CRM;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WhatsAppTemplate extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'crm_whatsapp_templates';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug',
        'category',
        'message',
        'description',
        'is_active',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Template categories.
     */
    const CATEGORY_GREETING = 'greeting';
    const CATEGORY_FOLLOW_UP = 'follow-up';
    const CATEGORY_PROPOSAL = 'proposal';
    const CATEGORY_INVOICE = 'invoice';
    const CATEGORY_THANK_YOU = 'thank-you';
    const CATEGORY_OTHER = 'other';

    /**
     * Get all category options.
     */
    public static function getCategoryOptions(): array
    {
        return [
            self::CATEGORY_GREETING => 'Greeting',
            self::CATEGORY_FOLLOW_UP => 'Follow Up',
            self::CATEGORY_PROPOSAL => 'Proposal',
            self::CATEGORY_INVOICE => 'Invoice',
            self::CATEGORY_THANK_YOU => 'Thank You',
            self::CATEGORY_OTHER => 'Other',
        ];
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        // Auto-generate slug
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->name);
            }

            // Ensure unique slug
            $originalSlug = $model->slug;
            $count = 1;
            while (static::where('slug', $model->slug)->exists()) {
                $model->slug = $originalSlug . '-' . $count++;
            }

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
     * Get the user who created this template.
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated this template.
     */
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // ==================== SCOPES ====================

    /**
     * Scope: Active templates only.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Filter by category.
     */
    public function scopeCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope: Search by name or message.
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('message', 'like', "%{$search}%")
              ->orWhere('category', 'like', "%{$search}%");
        });
    }

    // ==================== ACCESSORS ====================

    /**
     * Get category label.
     */
    public function getCategoryLabelAttribute(): string
    {
        return self::getCategoryOptions()[$this->category] ?? $this->category ?? '-';
    }

    /**
     * Get truncated message preview.
     */
    public function getMessagePreviewAttribute(): string
    {
        return Str::limit($this->message, 100);
    }

    // ==================== METHODS ====================

    /**
     * Get current Hijri year.
     */
    public static function getHijriYear(): int
    {
        // Approximate calculation: Hijri year is about 33 years behind Gregorian
        // More accurate formula based on Islamic calendar
        $gregorianYear = (int) date('Y');
        $gregorianMonth = (int) date('n');
        $gregorianDay = (int) date('j');
        
        // Julian Day Number calculation
        $a = (int) ((14 - $gregorianMonth) / 12);
        $y = $gregorianYear + 4800 - $a;
        $m = $gregorianMonth + 12 * $a - 3;
        
        $jd = $gregorianDay + (int) ((153 * $m + 2) / 5) + 365 * $y + (int) ($y / 4) - (int) ($y / 100) + (int) ($y / 400) - 32045;
        
        // Convert Julian Day to Hijri
        $l = $jd - 1948440 + 10632;
        $n = (int) (($l - 1) / 10631);
        $l = $l - 10631 * $n + 354;
        $j = ((int) ((10985 - $l) / 5316)) * ((int) ((50 * $l) / 17719)) + ((int) ($l / 5670)) * ((int) ((43 * $l) / 15238));
        $l = $l - ((int) ((30 - $j) / 15)) * ((int) ((17719 * $j) / 50)) - ((int) ($j / 16)) * ((int) ((15238 * $j) / 43)) + 29;
        $hijriMonth = (int) ((24 * $l) / 709);
        $hijriDay = $l - (int) ((709 * $hijriMonth) / 24);
        $hijriYear = 30 * $n + $j - 30;
        
        return $hijriYear;
    }

    /**
     * Get current Hijri date formatted.
     */
    public static function getHijriDate(): array
    {
        $gregorianYear = (int) date('Y');
        $gregorianMonth = (int) date('n');
        $gregorianDay = (int) date('j');
        
        // Julian Day Number calculation
        $a = (int) ((14 - $gregorianMonth) / 12);
        $y = $gregorianYear + 4800 - $a;
        $m = $gregorianMonth + 12 * $a - 3;
        
        $jd = $gregorianDay + (int) ((153 * $m + 2) / 5) + 365 * $y + (int) ($y / 4) - (int) ($y / 100) + (int) ($y / 400) - 32045;
        
        // Convert Julian Day to Hijri
        $l = $jd - 1948440 + 10632;
        $n = (int) (($l - 1) / 10631);
        $l = $l - 10631 * $n + 354;
        $j = ((int) ((10985 - $l) / 5316)) * ((int) ((50 * $l) / 17719)) + ((int) ($l / 5670)) * ((int) ((43 * $l) / 15238));
        $l = $l - ((int) ((30 - $j) / 15)) * ((int) ((17719 * $j) / 50)) - ((int) ($j / 16)) * ((int) ((15238 * $j) / 43)) + 29;
        $hijriMonth = (int) ((24 * $l) / 709);
        $hijriDay = $l - (int) ((709 * $hijriMonth) / 24);
        $hijriYear = 30 * $n + $j - 30;
        
        $hijriMonthNames = [
            1 => 'Muharram',
            2 => 'Safar',
            3 => 'Rabiul Awal',
            4 => 'Rabiul Akhir',
            5 => 'Jumadil Awal',
            6 => 'Jumadil Akhir',
            7 => 'Rajab',
            8 => 'Syaban',
            9 => 'Ramadhan',
            10 => 'Syawal',
            11 => 'Dzulqaidah',
            12 => 'Dzulhijjah',
        ];
        
        return [
            'day' => $hijriDay,
            'month' => $hijriMonth,
            'month_name' => $hijriMonthNames[$hijriMonth] ?? '',
            'year' => $hijriYear,
            'formatted' => $hijriDay . ' ' . ($hijriMonthNames[$hijriMonth] ?? '') . ' ' . $hijriYear . ' H',
        ];
    }

    /**
     * Parse message with client data.
     */
    public function parseMessage(Client $client, ?Project $project = null, string $sendTo = 'client'): string
    {
        $message = $this->message;

        // Client placeholders
        $message = str_replace('{client_name}', $client->name ?? '', $message);
        $message = str_replace('{company}', $client->company ?? '', $message);
        $message = str_replace('{client_company}', $client->company ?? '', $message);
        $message = str_replace('{email}', $client->email ?? '', $message);
        $message = str_replace('{client_email}', $client->email ?? '', $message);

        // PIC placeholders
        $message = str_replace('{pic_name}', $client->pic_name ?? '', $message);
        $message = str_replace('{pic_position}', $client->pic_position ?? '', $message);
        $message = str_replace('{pic_phone}', $client->pic_whatsapp_number ?? '', $message);

        // Dynamic recipient placeholder - bergantung kepada siapa pesan dikirim
        if ($sendTo === 'pic' && $client->has_pic) {
            $message = str_replace('{recipient_name}', $client->pic_name ?? '', $message);
        } else {
            $message = str_replace('{recipient_name}', $client->name ?? '', $message);
        }

        // Project placeholders (if provided)
        if ($project) {
            $message = str_replace('{project_name}', $project->name ?? '', $message);
            $message = str_replace('{project_category}', $project->category ?? '', $message);
            $message = str_replace('{project_status}', $project->status_label ?? '', $message);
            $message = str_replace('{project_budget}', $project->formatted_budget ?? '', $message);
            $message = str_replace('{project_start_date}', $project->start_date ? $project->start_date->format('d F Y') : '', $message);
            $message = str_replace('{project_end_date}', $project->end_date ? $project->end_date->format('d F Y') : '', $message);
        } else {
            // Remove project placeholders if no project selected
            $message = str_replace('{project_name}', '', $message);
            $message = str_replace('{project_category}', '', $message);
            $message = str_replace('{project_status}', '', $message);
            $message = str_replace('{project_budget}', '', $message);
            $message = str_replace('{project_start_date}', '', $message);
            $message = str_replace('{project_end_date}', '', $message);
        }

        // General placeholders
        $message = str_replace('{date}', now()->format('d F Y'), $message);
        $message = str_replace('{current_date}', now()->format('d F Y'), $message);
        $message = str_replace('{year}', now()->format('Y'), $message);
        $message = str_replace('{company_name}', config('app.name', 'Digiyok'), $message);

        // Hijri/Islamic calendar placeholders
        $hijriDate = self::getHijriDate();
        $message = str_replace('{hijri_year}', (string) $hijriDate['year'], $message);
        $message = str_replace('{hijri_month}', $hijriDate['month_name'], $message);
        $message = str_replace('{hijri_day}', (string) $hijriDate['day'], $message);
        $message = str_replace('{hijri_date}', $hijriDate['formatted'], $message);
        
        // Alias untuk kemudahan
        $message = str_replace('{tahun_hijriah}', (string) $hijriDate['year'], $message);
        $message = str_replace('{bulan_hijriah}', $hijriDate['month_name'], $message);
        $message = str_replace('{tanggal_hijriah}', $hijriDate['formatted'], $message);

        // Clean up multiple spaces and empty lines
        $message = preg_replace('/[ ]+/', ' ', $message);
        $message = preg_replace('/\n\s*\n\s*\n/', "\n\n", $message);

        return trim($message);
    }

    /**
     * Generate WhatsApp URL with parsed message for client.
     */
    public function generateWhatsappUrl(Client $client, ?Project $project = null, string $sendTo = 'client'): string
    {
        $message = $this->parseMessage($client, $project, $sendTo);
        
        if ($sendTo === 'pic' && $client->has_pic) {
            return $client->generatePicWhatsappUrl($message);
        }
        
        return $client->generateWhatsappUrl($message);
    }

    /**
     * Parse message with lead data.
     */
    public function fillTemplateForLead($lead): string
    {
        $message = $this->message;

        // Lead placeholders
        $message = str_replace('{lead_name}', $lead->name ?? '', $message);
        $message = str_replace('{lead_company}', $lead->company ?? '', $message);
        $message = str_replace('{lead_email}', $lead->email ?? '', $message);
        $message = str_replace('{lead_whatsapp}', $lead->whatsapp_number ?? '', $message);

        // Recipient placeholder for leads (always the lead's name)
        $message = str_replace('{recipient_name}', $lead->name ?? '', $message);

        // General placeholders
        $message = str_replace('{date}', now()->format('d F Y'), $message);
        $message = str_replace('{current_date}', now()->format('d F Y'), $message);
        $message = str_replace('{year}', now()->format('Y'), $message);
        $message = str_replace('{company_name}', config('app.name', 'Digiyok'), $message);

        // Hijri/Islamic calendar placeholders
        $hijriDate = self::getHijriDate();
        $message = str_replace('{hijri_year}', (string) $hijriDate['year'], $message);
        $message = str_replace('{hijri_month}', $hijriDate['month_name'], $message);
        $message = str_replace('{hijri_day}', (string) $hijriDate['day'], $message);
        $message = str_replace('{hijri_date}', $hijriDate['formatted'], $message);
        
        // Alias untuk kemudahan
        $message = str_replace('{tahun_hijriah}', (string) $hijriDate['year'], $message);
        $message = str_replace('{bulan_hijriah}', $hijriDate['month_name'], $message);
        $message = str_replace('{tanggal_hijriah}', $hijriDate['formatted'], $message);

        // Clean up multiple spaces and empty lines
        $message = preg_replace('/[ ]+/', ' ', $message);
        $message = preg_replace('/\n\s*\n\s*\n/', "\n\n", $message);

        return trim($message);
    }

    /**
     * Generate WhatsApp URL with parsed message for lead.
     */
    public function generateWhatsappUrlForLead($lead): string
    {
        $message = $this->fillTemplateForLead($lead);
        $phone = preg_replace('/[^0-9]/', '', $lead->whatsapp_number);
        
        // Add Indonesian country code if not present
        if (!str_starts_with($phone, '62')) {
            if (str_starts_with($phone, '0')) {
                $phone = '62' . substr($phone, 1); // 081902041124 → 62819020411124
            } else {
                $phone = '62' . $phone;
            }
        }
        
        $whatsappUrl = 'https://wa.me/' . $phone . '?text=' . urlencode($message);
        return $whatsappUrl;
    }
}