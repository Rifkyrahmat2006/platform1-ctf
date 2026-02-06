<?php

namespace App\Models\BioLink;

use Illuminate\Support\Facades\File;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BioLink extends Model
{
  use HasFactory;

  protected $table = "tm_bio_links";
  protected $fillable = ['name', 'icon', 'link', 'is_active'];

  public function getIconPathAttribute()
  {
    if ($this->icon) return 'img/bio_icon/' . $this->icon;
    else return null;
  }

  public function getShowIconAttribute()
  {
    return File::exists($this->iconPath) ? $this->iconPath : 'img/bio_icon/default.png';
  }

  public function getAvatarAttribute()
  {
    return '<img src="' . asset($this->showIcon) . '" alt="icon-' . $this->id . '" class="image-preview-sm">';
  }

  public function getNameWithIconAttribute()
  {
    return $this->icon . $this->name;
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
