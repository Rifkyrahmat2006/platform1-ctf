<?php

namespace App\Services\SEO;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use DOMDocument;
use DOMXPath;

class SeoScoreService
{
    protected $apiUrl;
    protected $apiKey;
    protected $useApi;

    public function __construct()
    {
        $this->apiUrl = env('SEO_API_URL', null);
        $this->apiKey = env('SEO_API_KEY', null);
        $this->useApi = !empty($this->apiUrl) && !empty($this->apiKey);
    }

    /**
     * Calculate SEO Score for an article
     * 
     * @param array $data Article data containing title, content, keyword, etc.
     * @return array SEO score and recommendations
     */
    public function calculateScore(array $data)
    {
        // Try API first if available
        if ($this->useApi) {
            try {
                return $this->calculateScoreViaApi($data);
            } catch (\Exception $e) {
                // Fallback to AISEO if API fails
                Log::warning('SEO API failed, using AISEO fallback: ' . $e->getMessage());
            }
        }

        // Use AISEO standard
        return $this->calculateScoreAISEO($data);
    }

    /**
     * Calculate SEO Score via API
     */
    protected function calculateScoreViaApi(array $data)
    {
        $response = Http::timeout(30)
            ->withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Accept' => 'application/json',
            ])
            ->post($this->apiUrl, [
                'title' => $data['title'] ?? '',
                'content' => $data['content'] ?? '',
                'keyword' => $data['keyword'] ?? '',
                'meta_description' => $data['meta_description'] ?? '',
                'url' => $data['url'] ?? '',
            ]);

        if ($response->successful()) {
            $result = $response->json();
            return [
                'score' => $result['score'] ?? 0,
                'recommendations' => $result['recommendations'] ?? [],
                'details' => $result['details'] ?? [],
                'method' => 'api'
            ];
        }

        throw new \Exception('API request failed: ' . $response->status());
    }

    /**
     * Calculate SEO Score using AISEO Standard
     */
    protected function calculateScoreAISEO(array $data)
    {
        $title = $data['title'] ?? '';
        $content = $data['content'] ?? '';
        $keyword = strtolower($data['keyword'] ?? '');
        $metaDescription = $data['meta_description'] ?? '';
        $slug = $data['slug'] ?? '';

        $score = 0;
        $recommendations = [];
        $details = [];

        // 1. Keyword in Title (15 points)
        if (!empty($keyword) && stripos($title, $keyword) !== false) {
            $score += 15;
            $details['keyword_in_title'] = ['status' => 'pass', 'points' => 15];
        } else {
            $recommendations[] = 'Tambahkan focus keyword "' . $keyword . '" di judul artikel';
            $details['keyword_in_title'] = ['status' => 'fail', 'points' => 0];
        }

        // 2. Keyword in First Paragraph (10 points)
        $firstParagraph = $this->getFirstParagraph($content);
        if (!empty($keyword) && stripos($firstParagraph, $keyword) !== false) {
            $score += 10;
            $details['keyword_in_first_paragraph'] = ['status' => 'pass', 'points' => 10];
        } else {
            $recommendations[] = 'Tambahkan focus keyword di paragraf pertama';
            $details['keyword_in_first_paragraph'] = ['status' => 'fail', 'points' => 0];
        }

        // 3. Keyword in Subheadings (10 points)
        $headings = $this->extractHeadings($content);
        $keywordInHeadings = false;
        foreach ($headings as $heading) {
            if (stripos($heading, $keyword) !== false) {
                $keywordInHeadings = true;
                break;
            }
        }
        if ($keywordInHeadings) {
            $score += 10;
            $details['keyword_in_subheadings'] = ['status' => 'pass', 'points' => 10];
        } else {
            $recommendations[] = 'Gunakan focus keyword di minimal satu subheading (H2/H3)';
            $details['keyword_in_subheadings'] = ['status' => 'fail', 'points' => 0];
        }

        // 4. Keyword Density (10 points)
        $density = $this->calculateKeywordDensity($content, $keyword);
        $details['keyword_density'] = ['value' => round($density, 2) . '%'];
        if ($density >= 1.0 && $density <= 2.5) {
            $score += 10;
            $details['keyword_density']['status'] = 'optimal';
            $details['keyword_density']['points'] = 10;
        } elseif ($density > 2.5) {
            $recommendations[] = 'Keyword density terlalu tinggi (' . round($density, 2) . '%), kurangi penggunaan keyword untuk menghindari keyword stuffing';
            $details['keyword_density']['status'] = 'high';
            $details['keyword_density']['points'] = 0;
        } else {
            $recommendations[] = 'Keyword density terlalu rendah (' . round($density, 2) . '%), tambahkan focus keyword secara natural';
            $details['keyword_density']['status'] = 'low';
            $details['keyword_density']['points'] = 0;
        }

        // 5. Content Length (15 points)
        $wordCount = str_word_count(strip_tags($content));
        $details['word_count'] = ['value' => $wordCount];
        if ($wordCount >= 800) {
            $score += 15;
            $details['word_count']['status'] = 'excellent';
            $details['word_count']['points'] = 15;
        } elseif ($wordCount >= 500) {
            $score += 10;
            $recommendations[] = 'Artikel cukup baik, namun akan lebih optimal jika mencapai 800+ kata';
            $details['word_count']['status'] = 'good';
            $details['word_count']['points'] = 10;
        } else {
            $recommendations[] = 'Artikel terlalu pendek (' . $wordCount . ' kata), minimal 500 kata untuk SEO optimal';
            $details['word_count']['status'] = 'short';
            $details['word_count']['points'] = 0;
        }

        // 6. Meta Description (10 points)
        $metaLength = strlen($metaDescription);
        $details['meta_description'] = ['length' => $metaLength];
        if ($metaLength >= 120 && $metaLength <= 160) {
            $score += 10;
            $details['meta_description']['status'] = 'optimal';
            $details['meta_description']['points'] = 10;

            // Check if keyword in meta description
            if (!empty($keyword) && stripos($metaDescription, $keyword) === false) {
                $recommendations[] = 'Tambahkan focus keyword di meta description';
            }
        } elseif ($metaLength > 0) {
            $recommendations[] = 'Meta description harus 120-160 karakter (saat ini: ' . $metaLength . ')';
            $details['meta_description']['status'] = 'invalid_length';
            $details['meta_description']['points'] = 0;
        } else {
            $recommendations[] = 'Tambahkan meta description (120-160 karakter)';
            $details['meta_description']['status'] = 'missing';
            $details['meta_description']['points'] = 0;
        }

        // 7. Image Alt Text (10 points)
        $images = $this->extractImages($content);
        $imagesWithAlt = 0;
        $totalImages = count($images);

        foreach ($images as $img) {
            if (!empty($img['alt'])) {
                $imagesWithAlt++;
            }
        }

        $details['image_alt_text'] = [
            'total' => $totalImages,
            'with_alt' => $imagesWithAlt
        ];

        if ($totalImages > 0) {
            if ($imagesWithAlt === $totalImages) {
                $score += 10;
                $details['image_alt_text']['status'] = 'excellent';
                $details['image_alt_text']['points'] = 10;
            } else {
                $recommendations[] = 'Tambahkan alt text pada semua gambar (' . $imagesWithAlt . '/' . $totalImages . ')';
                $details['image_alt_text']['status'] = 'incomplete';
                $details['image_alt_text']['points'] = 5;
                $score += 5;
            }
        } else {
            $details['image_alt_text']['status'] = 'no_images';
            $details['image_alt_text']['points'] = 0;
        }

        // 8. Internal Links (5 points)
        $internalLinks = $data['internal_links'] ?? 0;
        $details['internal_links'] = ['count' => $internalLinks];
        if ($internalLinks >= 2) {
            $score += 5;
            $details['internal_links']['status'] = 'good';
            $details['internal_links']['points'] = 5;
        } else {
            $recommendations[] = 'Tambahkan minimal 2 internal link ke artikel lain';
            $details['internal_links']['status'] = 'insufficient';
            $details['internal_links']['points'] = 0;
        }

        // 9. External Links (5 points)
        $externalLinks = $data['external_links'] ?? 0;
        $details['external_links'] = ['count' => $externalLinks];
        if ($externalLinks >= 1) {
            $score += 5;
            $details['external_links']['status'] = 'good';
            $details['external_links']['points'] = 5;
        } else {
            $recommendations[] = 'Tambahkan minimal 1 external link ke sumber terpercaya';
            $details['external_links']['status'] = 'insufficient';
            $details['external_links']['points'] = 0;
        }

        // 10. Heading Structure (5 points)
        $hasH1 = stripos($content, '<h1') !== false || !empty($title);
        $hasH2 = stripos($content, '<h2') !== false;
        $hasH3 = stripos($content, '<h3') !== false;

        $details['heading_structure'] = [
            'h1' => $hasH1,
            'h2' => $hasH2,
            'h3' => $hasH3
        ];

        if ($hasH1 && $hasH2) {
            $score += 5;
            $details['heading_structure']['status'] = 'good';
            $details['heading_structure']['points'] = 5;
        } else {
            $recommendations[] = 'Gunakan struktur heading yang jelas (H1, H2, H3)';
            $details['heading_structure']['status'] = 'incomplete';
            $details['heading_structure']['points'] = 0;
        }

        // 11. Readability (5 points)
        $readabilityScore = $this->calculateReadability($content);
        $details['readability'] = ['score' => $readabilityScore];
        if ($readabilityScore >= 60) {
            $score += 5;
            $details['readability']['status'] = 'good';
            $details['readability']['points'] = 5;
        } else {
            $recommendations[] = 'Tingkatkan readability: gunakan kalimat yang lebih pendek dan jelas';
            $details['readability']['status'] = 'needs_improvement';
            $details['readability']['points'] = 0;
        }

        return [
            'score' => min(100, $score),
            'recommendations' => $recommendations,
            'details' => $details,
            'method' => 'aiseo'
        ];
    }

    /**
     * Get first paragraph from content
     */
    protected function getFirstParagraph($content)
    {
        $content = strip_tags($content, '<p>');
        preg_match('/<p[^>]*>(.*?)<\/p>/is', $content, $matches);
        return $matches[1] ?? substr(strip_tags($content), 0, 500);
    }

    /**
     * Extract headings from content
     */
    protected function extractHeadings($content)
    {
        $headings = [];
        preg_match_all('/<h[2-3][^>]*>(.*?)<\/h[2-3]>/is', $content, $matches);
        if (!empty($matches[1])) {
            $headings = array_map('strip_tags', $matches[1]);
        }
        return $headings;
    }

    /**
     * Calculate keyword density
     */
    protected function calculateKeywordDensity($content, $keyword)
    {
        if (empty($keyword)) return 0;

        $text = strtolower(strip_tags($content));
        $totalWords = str_word_count($text);

        if ($totalWords === 0) return 0;

        $keywordCount = substr_count($text, strtolower($keyword));
        return ($keywordCount / $totalWords) * 100;
    }

    /**
     * Extract images from content
     */
    protected function extractImages($content)
    {
        $images = [];
        preg_match_all('/<img[^>]+>/i', $content, $matches);

        foreach ($matches[0] as $img) {
            preg_match('/alt=["\']([^"\']*)["\']/', $img, $altMatch);
            preg_match('/src=["\']([^"\']*)["\']/', $img, $srcMatch);

            $images[] = [
                'src' => $srcMatch[1] ?? '',
                'alt' => $altMatch[1] ?? ''
            ];
        }

        return $images;
    }

    /**
     * Calculate readability score (simple version)
     */
    protected function calculateReadability($content)
    {
        $text = strip_tags($content);
        $sentences = preg_split('/[.!?]+/', $text, -1, PREG_SPLIT_NO_EMPTY);
        $words = str_word_count($text);

        if (count($sentences) === 0) return 0;

        $avgWordsPerSentence = $words / count($sentences);

        // Simple scoring: ideal is 15-20 words per sentence
        if ($avgWordsPerSentence >= 15 && $avgWordsPerSentence <= 20) {
            return 80;
        } elseif ($avgWordsPerSentence < 15) {
            return 70;
        } else {
            return max(0, 100 - ($avgWordsPerSentence - 20) * 2);
        }
    }
}
