<?php

namespace App\Models\CRM;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class ProjectDocument extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     */
    protected $table = 'crm_project_documents';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'project_id',
        'name',
        'file_path',
        'file_type',
        'file_size',
        'document_type',
        'description',
        'uploaded_by',
    ];

    /**
     * Document type options.
     */
    const TYPE_CONTRACT = 'contract';
    const TYPE_PROPOSAL = 'proposal';
    const TYPE_INVOICE = 'invoice';
    const TYPE_OTHER = 'other';

    /**
     * Get all document type options.
     */
    public static function getDocumentTypeOptions(): array
    {
        return [
            self::TYPE_CONTRACT => 'Surat Kontrak',
            self::TYPE_PROPOSAL => 'Proposal',
            self::TYPE_INVOICE => 'Invoice',
            self::TYPE_OTHER => 'Lainnya',
        ];
    }

    // ==================== RELATIONSHIPS ====================

    /**
     * Get the project that owns the document.
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    /**
     * Get the user who uploaded this document.
     */
    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    // ==================== ACCESSORS ====================

    /**
     * Get formatted file size.
     */
    public function getFormattedFileSizeAttribute(): string
    {
        if (!$this->file_size) {
            return '-';
        }

        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }

    /**
     * Get document type label.
     */
    public function getDocumentTypeLabelAttribute(): string
    {
        return self::getDocumentTypeOptions()[$this->document_type] ?? $this->document_type;
    }

    /**
     * Get file URL.
     */
    public function getFileUrlAttribute(): string
    {
        return Storage::url($this->file_path);
    }

    /**
     * Get file icon based on file type.
     */
    public function getFileIconAttribute(): string
    {
        return match ($this->file_type) {
            'pdf' => 'mdi-file-pdf-box text-danger',
            'doc', 'docx' => 'mdi-file-word-box text-primary',
            'xls', 'xlsx' => 'mdi-file-excel-box text-success',
            'jpg', 'jpeg', 'png', 'gif' => 'mdi-file-image text-info',
            default => 'mdi-file-document text-secondary',
        };
    }
}