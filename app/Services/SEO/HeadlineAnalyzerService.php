<?php

namespace App\Services\SEO;

class HeadlineAnalyzerService
{
    protected $powerWords = [
        // Indonesian power words
        'rahasia',
        'terbukti',
        'dahsyat',
        'luar biasa',
        'gratis',
        'mudah',
        'cepat',
        'instan',
        'eksklusif',
        'terbatas',
        'premium',
        'ultimate',
        'komplet',
        'lengkap',
        'terbaik',
        'teratas',
        'top',
        'hebat',
        'mengejutkan',
        'mencengangkan',
        'penting',
        'wajib',
        'harus',
        'esensial',
        'fundamental',
        'powerful',
        'efektif',
        'praktis',
        'simpel',
        'sederhana',
        'jitu',
        'ampuh',
        'manjur',
        'sukses',
        'berhasil',
        'terpercaya',
        'terjamin',
        'aman',
        'nyaman',
        // English power words (commonly used in Indonesian articles)
        'secret',
        'proven',
        'amazing',
        'free',
        'easy',
        'quick',
        'instant',
        'exclusive',
        'limited',
        'complete',
        'best',
        'essential',
        'powerful'
    ];

    protected $emotionalWords = [
        'positive' => [
            'bahagia',
            'senang',
            'gembira',
            'sukses',
            'berhasil',
            'menang',
            'cinta',
            'indah',
            'sempurna',
            'luar biasa',
            'mengagumkan',
            'inspiring',
            'motivasi',
            'semangat',
            'optimis',
            'positif'
        ],
        'negative' => [
            'masalah',
            'kesalahan',
            'gagal',
            'bahaya',
            'risiko',
            'ancaman',
            'salah',
            'buruk',
            'hancur',
            'rugi',
            'benci',
            'marah',
            'sedih'
        ],
        'curiosity' => [
            'rahasia',
            'mengapa',
            'bagaimana',
            'apa',
            'siapa',
            'kapan',
            'mystery',
            'misteri',
            'tersembunyi',
            'terungkap',
            'terkuak'
        ],
        'urgency' => [
            'sekarang',
            'segera',
            'cepat',
            'terbatas',
            'deadline',
            'hari ini',
            'langsung',
            'instan',
            'waktunya',
            'jangan sampai',
            'terlambat'
        ]
    ];

    /**
     * Analyze headline/title
     * 
     * @param string $headline The headline to analyze
     * @param string|null $keyword Optional focus keyword
     * @return array Analysis results
     */
    public function analyze($headline, $keyword = null)
    {
        $headline = trim($headline);

        if (empty($headline)) {
            return [
                'score' => 0,
                'message' => 'Headline kosong',
                'analysis' => []
            ];
        }

        $analysis = [];
        $score = 0;

        // 1. Length Analysis (20 points)
        $lengthAnalysis = $this->analyzeLength($headline);
        $score += $lengthAnalysis['score'];
        $analysis['length'] = $lengthAnalysis;

        // 2. Word Count (15 points)
        $wordCountAnalysis = $this->analyzeWordCount($headline);
        $score += $wordCountAnalysis['score'];
        $analysis['word_count'] = $wordCountAnalysis;

        // 3. Power Words (15 points)
        $powerWordsAnalysis = $this->analyzePowerWords($headline);
        $score += $powerWordsAnalysis['score'];
        $analysis['power_words'] = $powerWordsAnalysis;

        // 4. Emotional Impact (15 points)
        $emotionAnalysis = $this->analyzeEmotion($headline);
        $score += $emotionAnalysis['score'];
        $analysis['emotion'] = $emotionAnalysis;

        // 5. Structure & Clarity (15 points)
        $structureAnalysis = $this->analyzeStructure($headline);
        $score += $structureAnalysis['score'];
        $analysis['structure'] = $structureAnalysis;

        // 6. Keyword Inclusion (10 points)
        if (!empty($keyword)) {
            $keywordAnalysis = $this->analyzeKeywordInclusion($headline, $keyword);
            $score += $keywordAnalysis['score'];
            $analysis['keyword'] = $keywordAnalysis;
        } else {
            $analysis['keyword'] = [
                'score' => 0,
                'status' => 'not_provided',
                'message' => 'Keyword tidak disediakan'
            ];
        }

        // 7. CTR Potential (10 points)
        $ctrAnalysis = $this->analyzeCTRPotential($headline);
        $score += $ctrAnalysis['score'];
        $analysis['ctr_potential'] = $ctrAnalysis;

        // Get overall tone
        $tone = $this->determineTone($emotionAnalysis);

        // Generate recommendations
        $recommendations = $this->generateRecommendations($analysis);

        return [
            'score' => min(100, $score),
            'grade' => $this->getGrade($score),
            'tone' => $tone,
            'analysis' => $analysis,
            'recommendations' => $recommendations,
            'headline' => $headline
        ];
    }

    /**
     * Analyze headline length
     */
    protected function analyzeLength($headline)
    {
        $length = mb_strlen($headline);

        $score = 0;
        $status = '';
        $message = '';

        if ($length >= 50 && $length <= 70) {
            $score = 20;
            $status = 'optimal';
            $message = 'Panjang headline optimal (' . $length . ' karakter)';
        } elseif ($length >= 40 && $length < 50) {
            $score = 15;
            $status = 'good';
            $message = 'Panjang headline baik, bisa sedikit ditambah (' . $length . ' karakter)';
        } elseif ($length > 70 && $length <= 80) {
            $score = 15;
            $status = 'slightly_long';
            $message = 'Headline sedikit panjang (' . $length . ' karakter)';
        } elseif ($length < 40) {
            $score = 5;
            $status = 'too_short';
            $message = 'Headline terlalu pendek (' . $length . ' karakter), ideal 50-70 karakter';
        } else {
            $score = 5;
            $status = 'too_long';
            $message = 'Headline terlalu panjang (' . $length . ' karakter), ideal 50-70 karakter';
        }

        return [
            'score' => $score,
            'max' => 20,
            'length' => $length,
            'status' => $status,
            'message' => $message
        ];
    }

    /**
     * Analyze word count
     */
    protected function analyzeWordCount($headline)
    {
        $wordCount = str_word_count($headline);

        $score = 0;
        $status = '';
        $message = '';

        if ($wordCount >= 6 && $wordCount <= 10) {
            $score = 15;
            $status = 'optimal';
            $message = 'Jumlah kata optimal (' . $wordCount . ' kata)';
        } elseif ($wordCount >= 4 && $wordCount < 6) {
            $score = 10;
            $status = 'good';
            $message = 'Jumlah kata baik (' . $wordCount . ' kata)';
        } elseif ($wordCount > 10 && $wordCount <= 12) {
            $score = 10;
            $status = 'slightly_long';
            $message = 'Sedikit terlalu banyak kata (' . $wordCount . ' kata)';
        } else {
            $score = 5;
            $status = $wordCount < 4 ? 'too_short' : 'too_long';
            $message = $wordCount < 4 ?
                'Terlalu sedikit kata (' . $wordCount . ' kata), ideal 6-10 kata' :
                'Terlalu banyak kata (' . $wordCount . ' kata), ideal 6-10 kata';
        }

        return [
            'score' => $score,
            'max' => 15,
            'word_count' => $wordCount,
            'status' => $status,
            'message' => $message
        ];
    }

    /**
     * Analyze power words
     */
    protected function analyzePowerWords($headline)
    {
        $headlineLower = strtolower($headline);
        $foundPowerWords = [];

        foreach ($this->powerWords as $word) {
            if (stripos($headlineLower, $word) !== false) {
                $foundPowerWords[] = $word;
            }
        }

        $count = count($foundPowerWords);
        $score = 0;
        $status = '';
        $message = '';

        if ($count >= 2) {
            $score = 15;
            $status = 'excellent';
            $message = 'Menggunakan ' . $count . ' power words';
        } elseif ($count === 1) {
            $score = 10;
            $status = 'good';
            $message = 'Menggunakan 1 power word';
        } else {
            $score = 0;
            $status = 'none';
            $message = 'Tidak ada power words, tambahkan kata seperti: terbaik, rahasia, mudah, cepat, dll';
        }

        return [
            'score' => $score,
            'max' => 15,
            'count' => $count,
            'found' => $foundPowerWords,
            'status' => $status,
            'message' => $message
        ];
    }

    /**
     * Analyze emotional impact
     */
    protected function analyzeEmotion($headline)
    {
        $headlineLower = strtolower($headline);
        $emotions = [
            'positive' => 0,
            'negative' => 0,
            'curiosity' => 0,
            'urgency' => 0
        ];

        foreach ($this->emotionalWords as $type => $words) {
            foreach ($words as $word) {
                if (stripos($headlineLower, $word) !== false) {
                    $emotions[$type]++;
                }
            }
        }

        $totalEmotional = array_sum($emotions);
        $score = 0;
        $status = '';
        $message = '';

        if ($totalEmotional >= 2) {
            $score = 15;
            $status = 'strong';
            $message = 'Emosi kuat terdeteksi';
        } elseif ($totalEmotional === 1) {
            $score = 10;
            $status = 'moderate';
            $message = 'Emosi moderat terdeteksi';
        } else {
            $score = 0;
            $status = 'neutral';
            $message = 'Tidak ada trigger emosi, tambahkan elemen emosional untuk engagement lebih tinggi';
        }

        return [
            'score' => $score,
            'max' => 15,
            'emotions' => $emotions,
            'total' => $totalEmotional,
            'status' => $status,
            'message' => $message
        ];
    }

    /**
     * Analyze structure and clarity
     */
    protected function analyzeStructure($headline)
    {
        $score = 0;
        $issues = [];

        // Check for numbers (usually good for headlines)
        if (preg_match('/\d+/', $headline)) {
            $score += 5;
        } else {
            $issues[] = 'Pertimbangkan menambahkan angka (misal: 5 Cara, 10 Tips)';
        }

        // Check for question format
        $isQuestion = preg_match('/\?$/', $headline);
        if ($isQuestion) {
            $score += 5;
        }

        // Check for colon (list format)
        $hasColon = strpos($headline, ':') !== false;
        if ($hasColon) {
            $score += 2;
        }

        // Check capitalization (should be title case or sentence case)
        $words = explode(' ', $headline);
        $capitalizedWords = 0;
        foreach ($words as $word) {
            if (mb_strlen($word) > 0 && mb_strtoupper(mb_substr($word, 0, 1)) === mb_substr($word, 0, 1)) {
                $capitalizedWords++;
            }
        }

        if ($capitalizedWords >= 1) {
            $score += 3;
        }

        $status = $score >= 10 ? 'good' : 'needs_improvement';

        return [
            'score' => min(15, $score),
            'max' => 15,
            'has_number' => preg_match('/\d+/', $headline) ? true : false,
            'is_question' => $isQuestion,
            'has_colon' => $hasColon,
            'status' => $status,
            'issues' => $issues
        ];
    }

    /**
     * Analyze keyword inclusion
     */
    protected function analyzeKeywordInclusion($headline, $keyword)
    {
        $hasKeyword = stripos($headline, $keyword) !== false;

        if ($hasKeyword) {
            // Check position (beginning is better)
            $position = stripos(strtolower($headline), strtolower($keyword));
            $headlineLength = strlen($headline);
            $positionPercent = ($position / $headlineLength) * 100;

            if ($positionPercent < 30) {
                $score = 10;
                $message = 'Keyword di awal headline (optimal)';
            } else {
                $score = 7;
                $message = 'Keyword ada di headline';
            }

            return [
                'score' => $score,
                'max' => 10,
                'status' => 'found',
                'position' => $position,
                'message' => $message
            ];
        }

        return [
            'score' => 0,
            'max' => 10,
            'status' => 'not_found',
            'message' => 'Keyword "' . $keyword . '" tidak ditemukan di headline'
        ];
    }

    /**
     * Analyze CTR potential
     */
    protected function analyzeCTRPotential($headline)
    {
        $score = 0;
        $factors = [];

        // How-to format
        if (preg_match('/\b(cara|how to|panduan|tutorial|langkah)\b/i', $headline)) {
            $score += 3;
            $factors[] = 'Format how-to/panduan';
        }

        // List format
        if (preg_match('/\d+\s+(cara|tips|alasan|manfaat|ide|strategi)/i', $headline)) {
            $score += 3;
            $factors[] = 'Format list/numbered';
        }

        // Question format
        if (preg_match('/\?$/', $headline)) {
            $score += 2;
            $factors[] = 'Format pertanyaan';
        }

        // Bracket/parenthesis (adds specificity)
        if (preg_match('/[\[\(]/', $headline)) {
            $score += 2;
            $factors[] = 'Menggunakan bracket untuk detail';
        }

        $status = $score >= 7 ? 'high' : ($score >= 4 ? 'medium' : 'low');

        return [
            'score' => min(10, $score),
            'max' => 10,
            'status' => $status,
            'factors' => $factors,
            'message' => 'CTR potential: ' . $status
        ];
    }

    /**
     * Determine overall tone
     */
    protected function determineTone($emotionAnalysis)
    {
        $emotions = $emotionAnalysis['emotions'];

        if ($emotions['urgency'] > 0) return 'urgent';
        if ($emotions['curiosity'] > 0) return 'curious';
        if ($emotions['positive'] > $emotions['negative']) return 'positive';
        if ($emotions['negative'] > 0) return 'negative';

        return 'neutral';
    }

    /**
     * Get grade from score
     */
    protected function getGrade($score)
    {
        if ($score >= 90) return 'A+';
        if ($score >= 80) return 'A';
        if ($score >= 70) return 'B';
        if ($score >= 60) return 'C';
        if ($score >= 50) return 'D';
        return 'F';
    }

    /**
     * Generate recommendations
     */
    protected function generateRecommendations($analysis)
    {
        $recommendations = [];

        foreach ($analysis as $key => $data) {
            if (isset($data['status'])) {
                if ($key === 'length' && !in_array($data['status'], ['optimal', 'good'])) {
                    $recommendations[] = $data['message'];
                }
                if ($key === 'word_count' && !in_array($data['status'], ['optimal', 'good'])) {
                    $recommendations[] = $data['message'];
                }
                if ($key === 'power_words' && $data['status'] === 'none') {
                    $recommendations[] = $data['message'];
                }
                if ($key === 'emotion' && $data['status'] === 'neutral') {
                    $recommendations[] = $data['message'];
                }
                if ($key === 'keyword' && $data['status'] === 'not_found') {
                    $recommendations[] = $data['message'];
                }
            }
            if (isset($data['issues']) && !empty($data['issues'])) {
                $recommendations = array_merge($recommendations, $data['issues']);
            }
        }

        return array_unique($recommendations);
    }
}
