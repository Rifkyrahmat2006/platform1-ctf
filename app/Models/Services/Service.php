<?php

namespace App\Models\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Service extends Model
{
  use HasFactory;

  protected $table = "tm_services";
  protected $fillable = ['name', 'slug', 'image', 'is_active', 'desc'];

  public function carousels()
  {
    return $this->hasMany(ServiceCarousel::class, 'service_id');
  }

  public function ourMission()
  {
    return $this->hasMany(ServiceOurMission::class, 'service_id');
  }

  public function about()
  {
    return $this->hasMany(ServiceAbout::class, 'service_id');
  }

  public function aboutDetail()
  {
    return $this->hasMany(ServiceAboutDetail::class, 'service_id');
  }

  // image
  public function getImagePathAttribute()
  {
    if ($this->image) return 'img/services/' . $this->image;
    else return null;
  }

  public function getShowImageAttribute()
  {
    return File::exists($this->imagePath) ? $this->imagePath : 'img/bio_icon/default.png';
  }

  public function getAvatarAttribute()
  {
    return '<div class="avatar-md">'
      . '<img src="' . asset($this->showImage) . '" alt="service-' . $this->id . '" class="avatar-img">'
      . '</div>';
  }

  public function getNameWithImageAttribute()
  {
    return $this->image . $this->name;
  }

  // scope
  public function scopeActive($query)
  {
    return $query->where('is_active', 1);
  }

  public function scopeInactive($query)
  {
    return $query->where('is_active', 0);
  }
}
