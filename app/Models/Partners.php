<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Support\Facades\File;

class Partners extends Model
{
  use HasFactory;

  protected $table = 'tm_partners';
  protected $fillable = ['name', 'photo', 'link'];

  public function getPhotoPathAttribute()
  {
    if ($this->photo) return 'img/partners/' . $this->photo;
    else return null;
  }

  public function getShowPhotoAttribute()
  {
    return File::exists($this->photoPath) ? $this->photoPath : 'img/service/default.png';
  }

  public function getAvatarAttribute()
  {
    return '<div class="avatar-md">'
      . '<img src="' . asset($this->showPhoto) . '" alt="service-' . $this->id . '" class="avatar-img">'
      . '</div>';
  }

  public function getNameWithPhotoAttribute()
  {
    return $this->photo . $this->name;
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
