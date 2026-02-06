<?php

namespace App\Http\Controllers\SEO;

use App\Http\Controllers\Controller;
use App\Models\News\Article;
use App\Services\SEO\SeoScoreService;
use App\Services\SEO\FocusKeywordService;
use App\Services\SEO\ReliabilityService;
use App\Services\SEO\HeadlineAnalyzerService;
use Illuminate\Http\Request;

class SeoController extends Controller
{
    protected $seoScoreService;
    protected $focusKeywordService;
    protected $reliabilityService;
    protected $headlineAnalyzerService;

    public function __construct(
        SeoScoreService $seoScoreService,
        FocusKeywordService $focusKeywordService,
        ReliabilityService $reliabilityService,
        HeadlineAnalyzerService $headlineAnalyzerService
    ) {
        $this->seoScoreService = $seoScoreService;
        $this->focusKeywordService = $focusKeywordService;
        $this->reliabilityService = $reliabilityService;
        $this->headlineAnalyzerService = $headlineAnalyzerService;
    }

    /**
     * Analyze SEO score for an article
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function analyzeSeoScore(Request $request)
    {
        $request->validate([
            'article_id' => 'sometimes|exists:tm_articles,id',
            'title' => 'required_without:article_id|string',
            'content' => 'required_without:article_id|string',
            'keyword' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'slug' => 'nullable|string',
        ]);

        if ($request->has('article_id')) {
            $article = Article::findOrFail($request->article_id);
            $data = $this->prepareArticleData($article);
        } else {
            $data = [
                'title' => $request->title,
                'content' => $request->content,
                'keyword' => $request->keyword ?? '',
                'meta_description' => $request->meta_description ?? '',
                'slug' => $request->slug ?? '',
                'internal_links' => $this->countLinks($request->content, true),
                'external_links' => $this->countLinks($request->content, false),
            ];
        }

        $result = $this->seoScoreService->calculateScore($data);

        // Update article if article_id provided
        if ($request->has('article_id')) {
            $article->update([
                'seo_score' => $result['score'],
                'seo_analysis' => $result,
                'last_seo_check' => now(),
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $result
        ]);
    }

    /**
     * Check focus keyword
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkFocusKeyword(Request $request)
    {
        $request->validate([
            'article_id' => 'sometimes|exists:tm_articles,id',
            'title' => 'required_without:article_id|string',
            'content' => 'required_without:article_id|string',
            'keyword' => 'required|string',
            'meta_description' => 'nullable|string',
            'slug' => 'nullable|string',
        ]);

        if ($request->has('article_id')) {
            $article = Article::findOrFail($request->article_id);
            $data = $this->prepareArticleData($article);
            $data['keyword'] = $request->keyword;
        } else {
            $data = [
                'title' => $request->title,
                'content' => $request->content,
                'keyword' => $request->keyword,
                'meta_description' => $request->meta_description ?? '',
                'slug' => $request->slug ?? '',
            ];
        }

        $result = $this->focusKeywordService->analyze($data);

        // Update article if article_id provided
        if ($request->has('article_id')) {
            $article->update([
                'focus_keyword' => $request->keyword,
                'keyword_analysis' => $result,
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $result
        ]);
    }

    /**
     * Check content reliability
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkReliability(Request $request)
    {
        $request->validate([
            'article_id' => 'sometimes|exists:tm_articles,id',
            'title' => 'required_without:article_id|string',
            'content' => 'required_without:article_id|string',
            'keyword' => 'nullable|string',
        ]);

        if ($request->has('article_id')) {
            $article = Article::findOrFail($request->article_id);
            $data = $this->prepareArticleData($article);
        } else {
            $data = [
                'title' => $request->title,
                'content' => $request->content,
                'keyword' => $request->keyword ?? '',
            ];
        }

        $result = $this->reliabilityService->analyze($data);

        // Update article if article_id provided
        if ($request->has('article_id')) {
            $article->update([
                'reliability_score' => $result['score'],
                'reliability_analysis' => $result,
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $result
        ]);
    }

    /**
     * Analyze headline
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function analyzeHeadline(Request $request)
    {
        $request->validate([
            'headline' => 'required|string',
            'keyword' => 'nullable|string',
            'article_id' => 'sometimes|exists:tm_articles,id',
        ]);

        $result = $this->headlineAnalyzerService->analyze(
            $request->headline,
            $request->keyword
        );

        // Update article if article_id provided
        if ($request->has('article_id')) {
            $article = Article::findOrFail($request->article_id);
            $article->update([
                'headline_score' => $result['score'],
                'headline_analysis' => $result,
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $result
        ]);
    }

    /**
     * Run complete SEO analysis
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function completeAnalysis(Request $request)
    {
        $request->validate([
            'article_id' => 'required|exists:tm_articles,id',
        ]);

        $article = Article::findOrFail($request->article_id);
        $data = $this->prepareArticleData($article);

        // Run all analyses
        $seoScore = $this->seoScoreService->calculateScore($data);

        $keywordAnalysis = null;
        if (!empty($article->focus_keyword)) {
            $data['keyword'] = $article->focus_keyword;
            $keywordAnalysis = $this->focusKeywordService->analyze($data);
        }

        $reliabilityAnalysis = $this->reliabilityService->analyze($data);
        $headlineAnalysis = $this->headlineAnalyzerService->analyze(
            $article->title,
            $article->focus_keyword
        );

        // Update article with all scores
        $article->update([
            'seo_score' => $seoScore['score'],
            'seo_analysis' => $seoScore,
            'keyword_analysis' => $keywordAnalysis,
            'reliability_score' => $reliabilityAnalysis['score'],
            'reliability_analysis' => $reliabilityAnalysis,
            'headline_score' => $headlineAnalysis['score'],
            'headline_analysis' => $headlineAnalysis,
            'internal_links_count' => $data['internal_links'],
            'external_links_count' => $data['external_links'],
            'last_seo_check' => now(),
        ]);

        return response()->json([
            'success' => true,
            'data' => [
                'seo_score' => $seoScore,
                'keyword_analysis' => $keywordAnalysis,
                'reliability' => $reliabilityAnalysis,
                'headline' => $headlineAnalysis,
                'overall_score' => round(($seoScore['score'] + $reliabilityAnalysis['score'] + $headlineAnalysis['score']) / 3),
            ]
        ]);
    }

    /**
     * Get article SEO summary
     * 
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function getSeoSummary($id)
    {
        $article = Article::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => [
                'article_id' => $article->id,
                'title' => $article->title,
                'seo_score' => $article->seo_score,
                'reliability_score' => $article->reliability_score,
                'headline_score' => $article->headline_score,
                'focus_keyword' => $article->focus_keyword,
                'meta_description' => $article->meta_description,
                'internal_links_count' => $article->internal_links_count,
                'external_links_count' => $article->external_links_count,
                'last_seo_check' => $article->last_seo_check,
                'seo_analysis' => $article->seo_analysis,
                'keyword_analysis' => $article->keyword_analysis,
                'reliability_analysis' => $article->reliability_analysis,
                'headline_analysis' => $article->headline_analysis,
            ]
        ]);
    }

    /**
     * Prepare article data for analysis
     * 
     * @param Article $article
     * @return array
     */
    protected function prepareArticleData(Article $article)
    {
        return [
            'title' => $article->title,
            'content' => $article->text,
            'keyword' => $article->focus_keyword ?? $article->keywords ?? '',
            'meta_description' => $article->meta_description ?? $article->excerpt ?? '',
            'slug' => $article->title_slug ?? '',
            'internal_links' => $this->countLinks($article->text, true),
            'external_links' => $this->countLinks($article->text, false),
        ];
    }

    /**
     * Count internal or external links
     * 
     * @param string $content
     * @param bool $internal
     * @return int
     */
    protected function countLinks($content, $internal = true)
    {
        preg_match_all('/<a[^>]+href=["\']([^"\']+)["\'][^>]*>/i', $content, $matches);

        if (empty($matches[1])) {
            return 0;
        }

        $count = 0;
        $currentDomain = parse_url(url('/'), PHP_URL_HOST);

        foreach ($matches[1] as $url) {
            $urlHost = parse_url($url, PHP_URL_HOST);

            // If no host, it's a relative URL (internal)
            if (!$urlHost) {
                if ($internal) $count++;
            } else {
                // Compare domains
                if ($internal && $urlHost === $currentDomain) {
                    $count++;
                } elseif (!$internal && $urlHost !== $currentDomain) {
                    $count++;
                }
            }
        }

        return $count;
    }
}
