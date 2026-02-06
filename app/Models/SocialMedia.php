<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SocialMedia extends Model
{
  use HasFactory;

  protected $table = "tref_social_medias";
  protected $fillable = ['name', 'icon', 'link'];

  public function mySocials()
  {
    return $this->hasMany('App\Models\BioLink\MySocial', 'social_media_id');
  }

  public function accounts()
  {
    return $this->hasMany('App\Models\Official\SocialMediaAccount', 'social_media_id');
  }

  public function getNameWithIconPrependAttribute()
  {
    return '<i class="' . $this->icon . ' mr-2"></i>' . $this->name;
  }

  public function getNameWithIconAppendAttribute()
  {
    return $this->name . '<i class="' . $this->icon . ' ml-2"></i>';
  }
}
