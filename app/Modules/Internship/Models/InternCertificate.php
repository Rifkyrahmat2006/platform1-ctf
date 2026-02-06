<?php

namespace App\Modules\Internship\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InternCertificate extends Model
{
    use HasFactory;

    protected $table = 'intern_certificates';

    protected $fillable = [
        'placement_id',
        'intern_id',
        'certificate_number',
        'certificate_type',
        'issue_date',
        'issued_by',
        'achievement_notes',
        'is_sent',
        'sent_at',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'is_sent' => 'boolean',
        'sent_at' => 'datetime',
    ];

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($certificate) {
            if (empty($certificate->certificate_number)) {
                $certificate->certificate_number = self::generateCertificateNumber();
            }
        });
    }

    /**
     * Generate unique certificate number
     * Format: INT-DIGIYOK/2025/11/0001
     */
    public static function generateCertificateNumber(): string
    {
        $year = now()->format('Y');
        $month = now()->format('m');
        
        $latest = self::whereYear('issue_date', $year)
                     ->whereMonth('issue_date', $month)
                     ->orderBy('id', 'desc')
                     ->first();
        
        $sequence = $latest ? intval(substr($latest->certificate_number, -4)) + 1 : 1;
        
        return 'INT-DIGIYOK/' . $year . '/' . $month . '/' . str_pad($sequence, 4, '0', STR_PAD_LEFT);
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
     * Get the issuer
     */
    public function issuer()
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    /**
     * Mark as sent
     */
    public function markAsSent()
    {
        $this->update([
            'is_sent' => true,
            'sent_at' => now(),
        ]);
    }



    /**
     * Scope completion certificates
     */
    public function scopeCompletion($query)
    {
        return $query->where('certificate_type', 'completion');
    }

    /**
     * Scope recommendation certificates
     */
    public function scopeRecommendation($query)
    {
        return $query->where('certificate_type', 'recommendation');
    }
}
