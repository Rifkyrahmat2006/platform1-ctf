<?php

namespace App\Models\News;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class ArticleArticleCategory extends Pivot
{
  use HasFactory;

  protected $table = "tas_article_article_category";

  public $incrementing = true;

  public function article()
  {
    return $this->belongsTo('App\Models\News\Article', 'article_id');
  }

  public function category()
  {
    return $this->belongsTo('App\Models\News\ArticleCategory', 'category_id');
  }
}
