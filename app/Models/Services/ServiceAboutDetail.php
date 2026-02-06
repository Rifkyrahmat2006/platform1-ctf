<?php

namespace App\Models\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ServiceAboutDetail extends Model
{
  use HasFactory;

  protected $table = 'tm_service_about_details';
  protected $fillable = [
    'title',
    'service_id',
    'desc',
    'image',
    'icon',
    'is_active'
  ];

  public function service()
  {
    return $this->belongsTo(Service::class, 'service_id');
  }

  // gambar
  public function getImagePathAttribute()
  {
    if ($this->image) return 'img/service_aboutDetail/' . $this->image;
    else return null;
  }

  public function getShowImageAttribute()
  {
    return File::exists($this->imagePath) ? $this->imagePath : 'img/bio_icon/default.png';
  }

  public function getAvatarAttribute()
  {
    return '<div class="image-preview-md d-inline-block mr-1">'
      . '<img src="' . asset($this->showImage) . '" alt="service-' . $this->id . '" class="avatar-img">'
      . '</div>';
  }

  public function getNameAttribute()
  {
    return 'About Detail, id: ' . $this->id;
  }

  public function getNameWithImageAttribute()
  {
    return $this->image . $this->name;
  }

  public function scopeActive($query)
  {
    return $query->where('is_active', 1);
  }

  public function scopeInactive($query)
  {
    return $query->where('is_active', 0);
  }
}
