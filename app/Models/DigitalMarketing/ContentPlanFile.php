<?php

namespace App\Models\DigitalMarketing;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ContentPlanFile extends Model
{
    use HasFactory;

    protected $table = 'content_plan_files';

    protected $fillable = [
        'content_plan_id',
        'type',
        'file_name',
        'file_path',
        'file_type',
        'link',
        'link_label',
        'order',
    ];

    public function contentPlan()
    {
        return $this->belongsTo(ContentPlan::class, 'content_plan_id');
    }

    // Accessors
    public function getIsFileAttribute()
    {
        return $this->type === 'file';
    }

    public function getIsLinkAttribute()
    {
        return $this->type === 'link';
    }

    public function getFileUrlAttribute()
    {
        if ($this->is_file && $this->file_path) {
            return asset('storage/' . $this->file_path);
        }
        return null;
    }

    public function getDisplayNameAttribute()
    {
        if ($this->is_file) {
            return $this->file_name ?: 'File ' . $this->id;
        }
        return $this->link_label ?: $this->link;
    }

    public function getIconAttribute()
    {
        if ($this->is_link) {
            return 'mdi mdi-link';
        }

        $extension = strtolower(pathinfo($this->file_name, PATHINFO_EXTENSION));
        
        $icons = [
            'pdf' => 'mdi mdi-file-pdf',
            'doc' => 'mdi mdi-file-word',
            'docx' => 'mdi mdi-file-word',
            'xls' => 'mdi mdi-file-excel',
            'xlsx' => 'mdi mdi-file-excel',
            'ppt' => 'mdi mdi-file-powerpoint',
            'pptx' => 'mdi mdi-file-powerpoint',
            'jpg' => 'mdi mdi-file-image',
            'jpeg' => 'mdi mdi-file-image',
            'png' => 'mdi mdi-file-image',
            'gif' => 'mdi mdi-file-image',
            'webp' => 'mdi mdi-file-image',
            'mp4' => 'mdi mdi-file-video',
            'mov' => 'mdi mdi-file-video',
            'avi' => 'mdi mdi-file-video',
            'mp3' => 'mdi mdi-file-music',
            'wav' => 'mdi mdi-file-music',
            'zip' => 'mdi mdi-folder-zip',
            'rar' => 'mdi mdi-folder-zip',
        ];

        return $icons[$extension] ?? 'mdi mdi-file';
    }

    public function getIsImageAttribute()
    {
        if (!$this->is_file) return false;
        
        $extension = strtolower(pathinfo($this->file_name, PATHINFO_EXTENSION));
        return in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
    }

    public function getIsVideoAttribute()
    {
        if (!$this->is_file) return false;
        
        $extension = strtolower(pathinfo($this->file_name, PATHINFO_EXTENSION));
        return in_array($extension, ['mp4', 'mov', 'avi', 'webm']);
    }
}
