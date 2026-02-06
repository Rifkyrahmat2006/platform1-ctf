<?php

namespace App\Models\BioLink;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MySocial extends Model
{
  use HasFactory;

  protected $table = "tm_my_socials";
  protected $fillable = ['social_media_id', 'username'];

  public function socialMedia()
  {
    return $this->belongsTo('App\Models\SocialMedia', 'social_media_id');
  }

  public function getLinkAttribute()
  {
    return $this->socialMedia->link . (substr($this->socialMedia->link, -1) != '/' ? '/' : null) . $this->username;
  }

  public function getLinkWithIconAttribute()
  {
    return '<i class="' . $this->socialMedia->icon . ' mr-2"></i><a href="' . $this->link . '" class="text-brand-blue-dark" target="_blank">' . $this->link . '</a>';
  }
}
