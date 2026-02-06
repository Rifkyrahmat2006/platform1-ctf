<?php

namespace App\Services\SEO;

class ReliabilityService
{
    /**
     * Check content reliability and quality
     * 
     * @param array $data Article data
     * @return array Reliability score and recommendations
     */
    public function analyze(array $data)
    {
        $title = $data['title'] ?? '';
        $content = $data['content'] ?? '';
        $keyword = $data['keyword'] ?? '';

        $score = 0;
        $maxScore = 100;
        $recommendations = [];
        $details = [];

        // 1. Logical Flow Check (20 points)
        $flowScore = $this->checkLogicalFlow($content);
        $score += $flowScore;
        $details['logical_flow'] = [
            'score' => $flowScore,
            'max' => 20,
            'status' => $flowScore >= 15 ? 'good' : 'needs_improvement'
        ];
        if ($flowScore < 15) {
            $recommendations[] = 'Tingkatkan alur penjelasan dengan struktur yang lebih logis dan terorganisir';
        }

        // 2. Paragraph Length Check (15 points)
        $paragraphScore = $this->checkParagraphLength($content);
        $score += $paragraphScore['score'];
        $details['paragraph_length'] = $paragraphScore;
        if ($paragraphScore['score'] < 12) {
            $recommendations[] = $paragraphScore['recommendation'];
        }

        // 3. Repetition Check (15 points)
        $repetitionScore = $this->checkRepetition($content);
        $score += $repetitionScore['score'];
        $details['repetition'] = $repetitionScore;
        if ($repetitionScore['score'] < 12) {
            $recommendations[] = $repetitionScore['recommendation'];
        }

        // 4. Keyword Stuffing Check (15 points)
        $stuffingScore = $this->checkKeywordStuffing($content, $keyword);
        $score += $stuffingScore['score'];
        $details['keyword_stuffing'] = $stuffingScore;
        if ($stuffingScore['score'] < 12) {
            $recommendations[] = $stuffingScore['recommendation'];
        }

        // 5. Grammar & Clarity (15 points)
        $grammarScore = $this->checkGrammarClarity($content);
        $score += $grammarScore['score'];
        $details['grammar_clarity'] = $grammarScore;
        if ($grammarScore['score'] < 12) {
            $recommendations[] = $grammarScore['recommendation'];
        }

        // 6. Readability Check (10 points)
        $readabilityScore = $this->checkReadability($content);
        $score += $readabilityScore['score'];
        $details['readability'] = $readabilityScore;
        if ($readabilityScore['score'] < 7) {
            $recommendations[] = $readabilityScore['recommendation'];
        }

        // 7. Paragraph Transitions (10 points)
        $transitionScore = $this->checkTransitions($content);
        $score += $transitionScore['score'];
        $details['transitions'] = $transitionScore;
        if ($transitionScore['score'] < 7) {
            $recommendations[] = $transitionScore['recommendation'];
        }

        // Overall assessment
        $status = $this->getStatusFromScore($score);

        return [
            'score' => $score,
            'max_score' => $maxScore,
            'percentage' => round(($score / $maxScore) * 100),
            'status' => $status,
            'recommendations' => $recommendations,
            'details' => $details
        ];
    }

    /**
     * Check logical flow of content
     */
    protected function checkLogicalFlow($content)
    {
        $score = 0;

        // Check if has proper heading structure
        $hasH2 = preg_match('/<h2[^>]*>/i', $content);
        $hasH3 = preg_match('/<h3[^>]*>/i', $content);

        if ($hasH2) $score += 10;
        if ($hasH3) $score += 5;

        // Check if has introduction and conclusion patterns
        $text = strtolower(strip_tags($content));
        $hasIntro = preg_match('/\b(introduction|pendahuluan|pengantar|dalam artikel ini|artikel ini akan)\b/', $text);
        $hasConclusion = preg_match('/\b(conclusion|kesimpulan|ringkasan|pada akhirnya|sebagai penutup)\b/', $text);

        if ($hasIntro || $hasConclusion) $score += 5;

        return min(20, $score);
    }

    /**
     * Check paragraph length
     */
    protected function checkParagraphLength($content)
    {
        $paragraphs = $this->extractParagraphs($content);
        $totalParagraphs = count($paragraphs);

        if ($totalParagraphs === 0) {
            return [
                'score' => 0,
                'max' => 15,
                'average_words' => 0,
                'long_paragraphs' => 0,
                'status' => 'no_paragraphs',
                'recommendation' => 'Pisahkan konten menjadi beberapa paragraf'
            ];
        }

        $totalWords = 0;
        $longParagraphs = 0;

        foreach ($paragraphs as $p) {
            $words = str_word_count($p);
            $totalWords += $words;
            if ($words > 150) $longParagraphs++;
        }

        $avgWords = $totalWords / $totalParagraphs;
        $longPercentage = ($longParagraphs / $totalParagraphs) * 100;

        $score = 15;
        $status = 'excellent';
        $recommendation = 'Panjang paragraf sudah optimal';

        if ($avgWords > 120 || $longPercentage > 30) {
            $score = 8;
            $status = 'needs_improvement';
            $recommendation = 'Beberapa paragraf terlalu panjang (rata-rata ' . round($avgWords) . ' kata), pecah menjadi paragraf lebih pendek';
        } elseif ($avgWords < 30) {
            $score = 10;
            $status = 'too_short';
            $recommendation = 'Paragraf terlalu pendek, gabungkan beberapa ide terkait';
        }

        return [
            'score' => $score,
            'max' => 15,
            'average_words' => round($avgWords),
            'long_paragraphs' => $longParagraphs,
            'total_paragraphs' => $totalParagraphs,
            'status' => $status,
            'recommendation' => $recommendation
        ];
    }

    /**
     * Check for excessive repetition
     */
    protected function checkRepetition($content)
    {
        $text = strtolower(strip_tags($content));
        $words = preg_split('/\s+/', $text);
        $words = array_filter($words, function ($word) {
            return strlen($word) > 4; // Only check words longer than 4 chars
        });

        $wordCount = array_count_values($words);
        arsort($wordCount);

        $topWords = array_slice($wordCount, 0, 10, true);
        $totalWords = count($words);

        $highRepetition = 0;
        foreach ($topWords as $word => $count) {
            $frequency = ($count / $totalWords) * 100;
            if ($frequency > 3) { // More than 3% is high repetition
                $highRepetition++;
            }
        }

        $score = 15;
        $status = 'good';
        $recommendation = 'Tidak ada repetisi kata berlebihan';

        if ($highRepetition > 3) {
            $score = 5;
            $status = 'high_repetition';
            $recommendation = 'Terlalu banyak pengulangan kata, gunakan sinonim dan variasi kata';
        } elseif ($highRepetition > 1) {
            $score = 10;
            $status = 'moderate_repetition';
            $recommendation = 'Ada beberapa kata yang terlalu sering diulang, pertimbangkan menggunakan sinonim';
        }

        return [
            'score' => $score,
            'max' => 15,
            'high_repetition_words' => $highRepetition,
            'status' => $status,
            'recommendation' => $recommendation
        ];
    }

    /**
     * Check for keyword stuffing
     */
    protected function checkKeywordStuffing($content, $keyword)
    {
        if (empty($keyword)) {
            return [
                'score' => 15,
                'max' => 15,
                'density' => 0,
                'status' => 'no_keyword',
                'recommendation' => ''
            ];
        }

        $text = strtolower(strip_tags($content));
        $totalWords = str_word_count($text);
        $keywordCount = substr_count($text, strtolower($keyword));
        $density = $totalWords > 0 ? ($keywordCount / $totalWords) * 100 : 0;

        $score = 15;
        $status = 'optimal';
        $recommendation = 'Keyword density optimal, tidak ada keyword stuffing';

        if ($density > 3.5) {
            $score = 0;
            $status = 'severe_stuffing';
            $recommendation = 'PERINGATAN: Keyword stuffing terdeteksi (' . round($density, 2) . '%), kurangi penggunaan keyword drastis';
        } elseif ($density > 2.5) {
            $score = 7;
            $status = 'mild_stuffing';
            $recommendation = 'Keyword density agak tinggi (' . round($density, 2) . '%), kurangi sedikit penggunaan keyword';
        }

        return [
            'score' => $score,
            'max' => 15,
            'density' => round($density, 2),
            'keyword_count' => $keywordCount,
            'status' => $status,
            'recommendation' => $recommendation
        ];
    }

    /**
     * Check grammar and clarity
     */
    protected function checkGrammarClarity($content)
    {
        $text = strip_tags($content);
        $sentences = preg_split('/[.!?]+/', $text, -1, PREG_SPLIT_NO_EMPTY);

        $totalSentences = count($sentences);
        $words = str_word_count($text);

        if ($totalSentences === 0) {
            return [
                'score' => 0,
                'max' => 15,
                'status' => 'no_content',
                'recommendation' => 'Konten tidak memiliki kalimat yang jelas'
            ];
        }

        $avgWordsPerSentence = $words / $totalSentences;

        $score = 15;
        $status = 'good';
        $recommendation = 'Struktur kalimat sudah baik';

        if ($avgWordsPerSentence > 25) {
            $score = 8;
            $status = 'too_complex';
            $recommendation = 'Kalimat terlalu panjang (rata-rata ' . round($avgWordsPerSentence) . ' kata), gunakan kalimat lebih pendek untuk clarity';
        } elseif ($avgWordsPerSentence < 8) {
            $score = 10;
            $status = 'too_simple';
            $recommendation = 'Kalimat terlalu pendek, gabungkan ide-ide terkait';
        }

        return [
            'score' => $score,
            'max' => 15,
            'avg_words_per_sentence' => round($avgWordsPerSentence),
            'total_sentences' => $totalSentences,
            'status' => $status,
            'recommendation' => $recommendation
        ];
    }

    /**
     * Check readability
     */
    protected function checkReadability($content)
    {
        $text = strip_tags($content);
        $sentences = preg_split('/[.!?]+/', $text, -1, PREG_SPLIT_NO_EMPTY);
        $words = str_word_count($text);
        $syllables = $this->countSyllables($text);

        if (count($sentences) === 0 || $words === 0) {
            return [
                'score' => 0,
                'max' => 10,
                'status' => 'no_content',
                'recommendation' => 'Tidak ada konten untuk dianalisis'
            ];
        }

        // Flesch Reading Ease approximation
        $fleschScore = 206.835 - 1.015 * ($words / count($sentences)) - 84.6 * ($syllables / $words);
        $fleschScore = max(0, min(100, $fleschScore));

        $score = 10;
        $status = 'good';
        $recommendation = 'Readability baik';

        if ($fleschScore < 50) {
            $score = 5;
            $status = 'difficult';
            $recommendation = 'Konten sulit dibaca, gunakan bahasa yang lebih sederhana';
        } elseif ($fleschScore < 60) {
            $score = 7;
            $status = 'moderate';
            $recommendation = 'Readability cukup, bisa ditingkatkan dengan menyederhanakan beberapa kalimat';
        }

        return [
            'score' => $score,
            'max' => 10,
            'flesch_score' => round($fleschScore),
            'status' => $status,
            'recommendation' => $recommendation
        ];
    }

    /**
     * Check paragraph transitions
     */
    protected function checkTransitions($content)
    {
        $text = strtolower(strip_tags($content));

        $transitionWords = [
            'namun',
            'tetapi',
            'akan tetapi',
            'namun demikian',
            'selain itu',
            'di sisi lain',
            'sebaliknya',
            'oleh karena itu',
            'dengan demikian',
            'sehingga',
            'pertama',
            'kedua',
            'ketiga',
            'selanjutnya',
            'akhirnya',
            'misalnya',
            'contohnya',
            'sebagai contoh',
            'kesimpulannya',
            'pada akhirnya',
            'singkatnya'
        ];

        $foundTransitions = 0;
        foreach ($transitionWords as $word) {
            if (stripos($text, $word) !== false) {
                $foundTransitions++;
            }
        }

        $paragraphs = $this->extractParagraphs($content);
        $paragraphCount = count($paragraphs);

        $score = 10;
        $status = 'excellent';
        $recommendation = 'Transisi paragraf sudah baik';

        if ($paragraphCount > 5 && $foundTransitions < 3) {
            $score = 4;
            $status = 'poor';
            $recommendation = 'Tambahkan kata transisi untuk menghubungkan paragraf (namun, selain itu, oleh karena itu, dll)';
        } elseif ($paragraphCount > 3 && $foundTransitions < 2) {
            $score = 7;
            $status = 'needs_improvement';
            $recommendation = 'Gunakan lebih banyak kata transisi untuk alur yang lebih halus';
        }

        return [
            'score' => $score,
            'max' => 10,
            'transitions_found' => $foundTransitions,
            'paragraph_count' => $paragraphCount,
            'status' => $status,
            'recommendation' => $recommendation
        ];
    }

    /**
     * Extract paragraphs from content
     */
    protected function extractParagraphs($content)
    {
        $content = strip_tags($content, '<p>');
        preg_match_all('/<p[^>]*>(.*?)<\/p>/is', $content, $matches);

        if (!empty($matches[1])) {
            return array_map('strip_tags', $matches[1]);
        }

        // Fallback: split by double newlines
        $paragraphs = preg_split('/\n\s*\n/', strip_tags($content));
        return array_filter($paragraphs);
    }

    /**
     * Count syllables (approximation for Indonesian)
     */
    protected function countSyllables($text)
    {
        $text = strtolower(strip_tags($text));
        // Simple approximation: count vowels as syllable indicators
        return preg_match_all('/[aiueo]/', $text);
    }

    /**
     * Get status from score
     */
    protected function getStatusFromScore($score)
    {
        if ($score >= 85) return 'excellent';
        if ($score >= 70) return 'good';
        if ($score >= 50) return 'fair';
        return 'poor';
    }
}
