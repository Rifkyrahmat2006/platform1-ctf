<?php

namespace App\Models\News;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
  use HasFactory;

  protected $table = "tm_authors";
  protected $fillable = ['name', 'bio'];

  public function articles()
  {
    return $this->hasMany('App\Models\News\Article', 'author_id');
  }
}
