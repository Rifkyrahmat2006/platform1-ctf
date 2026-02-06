<?php

namespace App\Services\SEO;

class FocusKeywordService
{
    /**
     * Check focus keyword placement and density
     * 
     * @param array $data Article data
     * @return array Analysis result with status: optimal, medium, or poor
     */
    public function analyze(array $data)
    {
        $title = $data['title'] ?? '';
        $content = $data['content'] ?? '';
        $keyword = strtolower($data['keyword'] ?? '');
        $metaDescription = $data['meta_description'] ?? '';
        $slug = $data['slug'] ?? '';

        if (empty($keyword)) {
            return [
                'status' => 'poor',
                'score' => 0,
                'message' => 'Focus keyword tidak ditemukan',
                'checks' => []
            ];
        }

        $checks = [];
        $passedChecks = 0;
        $totalChecks = 8;

        // 1. Keyword in Title
        $inTitle = stripos($title, $keyword) !== false;
        $checks['in_title'] = [
            'passed' => $inTitle,
            'label' => 'Keyword di Judul',
            'recommendation' => $inTitle ? 'Keyword ditemukan di judul ✓' : 'Tambahkan keyword di judul artikel'
        ];
        if ($inTitle) $passedChecks++;

        // 2. Keyword in First Paragraph
        $firstParagraph = $this->getFirstParagraph($content);
        $inFirstParagraph = stripos($firstParagraph, $keyword) !== false;
        $checks['in_first_paragraph'] = [
            'passed' => $inFirstParagraph,
            'label' => 'Keyword di Paragraf Pertama',
            'recommendation' => $inFirstParagraph ? 'Keyword ditemukan di paragraf pertama ✓' : 'Tambahkan keyword di 100 kata pertama'
        ];
        if ($inFirstParagraph) $passedChecks++;

        // 3. Keyword in Subheadings
        $headings = $this->extractHeadings($content);
        $inSubheading = false;
        foreach ($headings as $heading) {
            if (stripos($heading, $keyword) !== false) {
                $inSubheading = true;
                break;
            }
        }
        $checks['in_subheading'] = [
            'passed' => $inSubheading,
            'label' => 'Keyword di Subheading',
            'recommendation' => $inSubheading ? 'Keyword ditemukan di subheading ✓' : 'Gunakan keyword di minimal 1 subheading (H2/H3)'
        ];
        if ($inSubheading) $passedChecks++;

        // 4. Keyword in Content
        $inContent = stripos(strtolower($content), $keyword) !== false;
        $checks['in_content'] = [
            'passed' => $inContent,
            'label' => 'Keyword di Konten',
            'recommendation' => $inContent ? 'Keyword ditemukan dalam konten ✓' : 'Keyword tidak ditemukan dalam konten'
        ];
        if ($inContent) $passedChecks++;

        // 5. Keyword in Slug
        $inSlug = stripos(strtolower($slug), $keyword) !== false;
        $checks['in_slug'] = [
            'passed' => $inSlug,
            'label' => 'Keyword di URL Slug',
            'recommendation' => $inSlug ? 'Keyword ditemukan di URL ✓' : 'Gunakan keyword di URL slug'
        ];
        if ($inSlug) $passedChecks++;

        // 6. Keyword in Meta Description
        $inMetaDescription = stripos(strtolower($metaDescription), $keyword) !== false;
        $checks['in_meta_description'] = [
            'passed' => $inMetaDescription,
            'label' => 'Keyword di Meta Description',
            'recommendation' => $inMetaDescription ? 'Keyword ditemukan di meta description ✓' : 'Tambahkan keyword di meta description'
        ];
        if ($inMetaDescription) $passedChecks++;

        // 7. Keyword in Image Alt Text
        $images = $this->extractImages($content);
        $inAltText = false;
        foreach ($images as $img) {
            if (stripos(strtolower($img['alt']), $keyword) !== false) {
                $inAltText = true;
                break;
            }
        }
        $checks['in_alt_text'] = [
            'passed' => $inAltText,
            'label' => 'Keyword di Alt Text Gambar',
            'recommendation' => $inAltText ? 'Keyword ditemukan di alt text gambar ✓' : 'Gunakan keyword di alt text minimal 1 gambar'
        ];
        if ($inAltText) $passedChecks++;

        // 8. Keyword Density Check (1% - 2.5%)
        $density = $this->calculateKeywordDensity($content, $keyword);
        $densityOptimal = $density >= 1.0 && $density <= 2.5;

        $densityMessage = '';
        if ($density < 1.0) {
            $densityMessage = 'Density terlalu rendah (' . round($density, 2) . '%), tambahkan keyword secara natural';
        } elseif ($density > 2.5) {
            $densityMessage = 'Density terlalu tinggi (' . round($density, 2) . '%), kurangi penggunaan keyword';
        } else {
            $densityMessage = 'Density optimal (' . round($density, 2) . '%) ✓';
        }

        $checks['density'] = [
            'passed' => $densityOptimal,
            'label' => 'Keyword Density',
            'value' => round($density, 2) . '%',
            'recommendation' => $densityMessage
        ];
        if ($densityOptimal) $passedChecks++;

        // Calculate overall status
        $percentage = ($passedChecks / $totalChecks) * 100;

        if ($percentage >= 75) {
            $status = 'optimal';
            $message = 'Focus keyword placement sangat baik!';
        } elseif ($percentage >= 50) {
            $status = 'medium';
            $message = 'Focus keyword placement cukup baik, namun masih bisa ditingkatkan';
        } else {
            $status = 'poor';
            $message = 'Focus keyword placement perlu diperbaiki';
        }

        return [
            'status' => $status,
            'score' => round($percentage),
            'passed_checks' => $passedChecks,
            'total_checks' => $totalChecks,
            'message' => $message,
            'keyword' => $keyword,
            'density' => round($density, 2),
            'checks' => $checks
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
     * Get recommendations for improving keyword placement
     */
    public function getRecommendations($analysis)
    {
        $recommendations = [];

        foreach ($analysis['checks'] as $key => $check) {
            if (!$check['passed']) {
                $recommendations[] = $check['recommendation'];
            }
        }

        return $recommendations;
    }
}
