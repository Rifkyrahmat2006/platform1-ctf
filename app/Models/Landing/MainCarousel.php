<?php

namespace App\Models\Landing;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use File;

class MainCarousel extends Model
{
  use HasFactory;

  protected $table = "tm_main_carousels";
  protected $fillable = ['image', 'is_active'];

  public function getImagePathAttribute()
  {
    if ($this->image) return 'img/carousel/' . $this->image;
    else return null;
  }

  public function getShowImageAttribute()
  {
    return File::exists($this->imagePath) ? $this->imagePath : 'img/service/default.png';
  }

  public function getAvatarAttribute()
  {
    return '<div class="image-preview-md d-inline-block mr-1">'
      . '<img src="' . asset($this->showImage) . '" alt="service-' . $this->id . '" class="avatar-img">'
      . '</div>';
  }

  public function getNameAttribute()
  {
    return 'Korsel ' . $this->id;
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
