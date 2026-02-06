<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\File;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
  use HasApiTokens, HasFactory, Notifiable, HasRoles;

  /**
   * The attributes that are mass assignable.
   *
   * @var string[]
   */
  protected $fillable = [
    'name',
    'photo',
    'email',
    'username',
    'password',
    'unit_id',
    'role_id',
    'is_active',
  ];

  /**
   * The attributes that should be hidden for serialization.
   *
   * @var array
   */
  protected $hidden = [
    'password',
    'remember_token',
  ];

  /**
   * The attributes that should be cast.
   *
   * @var array
   */
  protected $casts = [
    'email_verified_at' => 'datetime',
  ];

  public function unit()
  {
    return $this->belongsTo('App\Models\Unit', 'unit_id');
  }

  // Legacy role relationship (commented out - using Spatie Roles instead)
  // public function role()
  // {
  //   return $this->belongsTo('App\Models\UserRole', 'role_id');
  // }

  public function accProjects()
  {
    return $this->hasMany('App\Models\Project\Project', 'acc_user_id');
  }

  public function getPhotoPathAttribute()
  {
    if ($this->photo) return 'img/photo/pegawai/' . $this->photo;
    else return null;
  }

  public function getShowPhotoAttribute()
  {
    return File::exists($this->photoPath) ? $this->photoPath : 'img/undraw_profile.svg';
  }

  public function scopeAktif($query)
  {
    return $query->where('is_active', 1);
  }
}
