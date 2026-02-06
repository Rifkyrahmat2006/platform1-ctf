<?php

namespace App\Models\News;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;
use Jenssegers\Date\Date;
use Spatie\Tags\HasTags;

class Article extends Model
{
  use HasFactory;
  use HasTags;

  protected $table = "tm_articles";
  protected $fillable = [
    'author_id',
    'title',
    'title_slug',
    'text',
    'keywords',
    'excerpt',
    'thumbnail',
    'reading_time',
    'is_draft',
    'is_active',
    'published_at',
    // SEO Fields
    'focus_keyword',
    'meta_description',
    'canonical_url',
    'seo_score',
    'seo_analysis',
    'keyword_analysis',
    'reliability_score',
    'reliability_analysis',
    'headline_score',
    'headline_analysis',
    'image_alt_texts',
    'internal_links_count',
    'external_links_count',
    'last_seo_check'
  ];

  protected $casts = [
    'seo_analysis' => 'array',
    'keyword_analysis' => 'array',
    'reliability_analysis' => 'array',
    'headline_analysis' => 'array',
    'image_alt_texts' => 'array',
    'last_seo_check' => 'datetime',
    'published_at' => 'datetime',
  ];

  public function author()
  {
    return $this->belongsTo('App\Models\News\Author', 'author_id');
  }

  public function categories()
  {
    return $this->belongsToMany('App\Models\News\ArticleCategory', 'tas_article_article_category', 'article_id', 'category_id');
  }

  public function getIdSlugAttribute()
  {
    return $this->id . ($this->title_slug ? '-' . $this->title_slug : null);
  }

  public function getThumbnailPathAttribute()
  {
    if ($this->thumbnail) return 'img/thumbnail/' . $this->thumbnail;
    else return null;
  }

  public function getThumbnailSmPathAttribute()
  {
    if ($this->thumbnail) return 'img/thumbnail/' . $this->thumbnail . '.webp';
    else return null;
  }

  public function getShowThumbnailAttribute()
  {
    return File::exists($this->thumbnailPath) ? $this->thumbnailPath : 'img/service/default.png';
  }

  public function getShowThumbnailSmAttribute()
  {
    return File::exists($this->thumbnailSmPath) ? $this->thumbnailSmPath : $this->showThumbnail;
  }

  public function getThumbnailPreviewAttribute()
  {
    return '<div class="image-preview-md">'
      . '<img src="' . asset($this->showThumbnailSm) . '" alt="service-' . $this->id . '" class="avatar-img">'
      . '</div>';
  }

  public function getCreatedAtIdAttribute()
  {
    Date::setLocale('id');
    return Date::parse($this->created_at)->format('j F Y');
  }

  public function getPublishedAtIdAttribute()
  {
    Date::setLocale('id');
    return $this->published_at ? Date::parse($this->published_at)->format('j F Y') : null;
  }

  public function getPublishedAtIdFullAttribute()
  {
    Date::setLocale('id');
    return $this->published_at ? Date::parse($this->published_at)->format('l, j F Y H.i') : null;
  }

  public function getImplodedCategoriesAttribute()
  {
    return $this->categories()->count() > 0 ? implode(', ', $this->categories()->select('name')->pluck('name')->toArray()) : null;
  }

  public function scopeDraft($query)
  {
    return $query->where('is_draft', 1);
  }

  public function scopePublished($query)
  {
    return $query->where('is_draft', 0);
  }

  public function scopeActive($query)
  {
    return $query->where('is_active', 1);
  }

  public function scopeInactive($query)
  {
    return $query->where('is_active', 0);
  }

  /**
   * Get SEO score status
   */
  public function getSeoScoreStatusAttribute()
  {
    if ($this->seo_score >= 80) return 'excellent';
    if ($this->seo_score >= 60) return 'good';
    if ($this->seo_score >= 40) return 'fair';
    return 'poor';
  }

  /**
   * Get reliability score status
   */
  public function getReliabilityScoreStatusAttribute()
  {
    if ($this->reliability_score >= 85) return 'excellent';
    if ($this->reliability_score >= 70) return 'good';
    if ($this->reliability_score >= 50) return 'fair';
    return 'poor';
  }

  /**
   * Get headline score grade
   */
  public function getHeadlineScoreGradeAttribute()
  {
    if ($this->headline_score >= 90) return 'A+';
    if ($this->headline_score >= 80) return 'A';
    if ($this->headline_score >= 70) return 'B';
    if ($this->headline_score >= 60) return 'C';
    if ($this->headline_score >= 50) return 'D';
    return 'F';
  }

  /**
   * Get overall SEO health (average of all scores)
   */
  public function getOverallSeoHealthAttribute()
  {
    $scores = [
      $this->seo_score,
      $this->reliability_score,
      $this->headline_score
    ];

    $total = array_sum($scores);
    $count = count(array_filter($scores, function ($score) {
      return $score > 0;
    }));

    return $count > 0 ? round($total / $count) : 0;
  }

  /**
   * Check if SEO analysis is outdated (older than 7 days)
   */
  public function isSeoAnalysisOutdated()
  {
    if (!$this->last_seo_check) return true;
    return $this->last_seo_check->diffInDays(now()) > 7;
  }

  /**
   * Get keyword analysis status
   */
  public function getKeywordStatusAttribute()
  {
    if (!$this->keyword_analysis) return 'not_analyzed';
    return $this->keyword_analysis['status'] ?? 'unknown';
  }

  /**
   * Get SEO recommendations
   */
  public function getSeoRecommendationsAttribute()
  {
    $recommendations = [];

    if ($this->seo_analysis && isset($this->seo_analysis['recommendations'])) {
      $recommendations = array_merge($recommendations, $this->seo_analysis['recommendations']);
    }

    if ($this->reliability_analysis && isset($this->reliability_analysis['recommendations'])) {
      $recommendations = array_merge($recommendations, $this->reliability_analysis['recommendations']);
    }

    if ($this->headline_analysis && isset($this->headline_analysis['recommendations'])) {
      $recommendations = array_merge($recommendations, $this->headline_analysis['recommendations']);
    }

    return array_unique($recommendations);
  }

  /**
   * Scope: Articles with good SEO
   */
  public function scopeGoodSeo($query, $minScore = 60)
  {
    return $query->where('seo_score', '>=', $minScore);
  }

  /**
   * Scope: Articles needing SEO improvement
   */
  public function scopeNeedsSeoImprovement($query, $maxScore = 40)
  {
    return $query->where('seo_score', '<', $maxScore)
      ->orWhereNull('seo_score');
  }

  /**
   * Scope: Articles with outdated SEO analysis
   */
  public function scopeOutdatedSeo($query, $days = 7)
  {
    return $query->where(function ($q) use ($days) {
      $q->whereNull('last_seo_check')
        ->orWhere('last_seo_check', '<', now()->subDays($days));
    });
  }
}
