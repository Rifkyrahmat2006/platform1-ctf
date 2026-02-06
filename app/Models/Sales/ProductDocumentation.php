<?php

namespace App\Models\Sales;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Route;

class ProductDocumentation extends Model
{
    use HasFactory;

    protected $table = 'tm_product_documentation';

    protected $fillable = [
        'product_id',
        'title',
        'slug',
        'description',
        'document_type',
        'file_path',
        'file_name',
        'mime_type',
        'file_size',
        'version_label',
        'version_number',
        'is_published',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'version_number' => 'integer',
        'is_published' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the product this documentation belongs to
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    /**
     * Scope: Only published documents
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    /**
     * Scope: Filter by document type
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('document_type', $type);
    }

    /**
     * Get the full file path
     */
    public function getFullPath(): string
    {
        return storage_path('app/public/' . ltrim($this->file_path, '/'));
    }

    /**
     * Get the download URL
     */
    public function getDownloadUrl(): string
    {
        if (Route::has('sales.documentation.download')) {
            return route('sales.documentation.download', $this->id);
        }

        return '#';
    }

    /**
     * Get formatted file size
     */
    public function getFormattedFileSize(): string
    {
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));

        return round($bytes, 2) . ' ' . $units[$pow];
    }
}
