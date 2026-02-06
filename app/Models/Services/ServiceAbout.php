<?php

namespace App\Models\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ServiceAbout extends Model
{
  use HasFactory;

  protected $table = 'tm_service_abouts';
  protected $fillable = [
    'name',
    'desc',
    'service_id'
  ];

  public function service()
  {
    return $this->belongsTo(Service::class, 'service_id');
  }
}
