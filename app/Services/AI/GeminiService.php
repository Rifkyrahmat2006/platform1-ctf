<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    protected $apiKey;
    protected $apiUrl;
    protected $model;

    public function __construct()
    {
        $this->apiKey = env('GEMINI_API_KEY', '');
        $this->model = env('GEMINI_MODEL', 'gemini-2.5-flash');
        $this->apiUrl = "https://generativelanguage.googleapis.com/v1beta/models/{$this->model}:generateContent";
    }

    /**
     * Check if Gemini API is configured
     */
    public function isConfigured(): bool
    {
        return !empty($this->apiKey);
    }

    /**
     * Generate article ideas based on topic
     */
    public function generateArticleIdeas(string $topic, int $count = 5): array
    {
        $prompt = "Berikan {$count} ide judul artikel yang menarik tentang topik: \"{$topic}\". 
        
        Berikan hanya judul-judul artikel dalam format list, satu judul per baris.
        Pastikan judul SEO-friendly, menarik, dan menggunakan Bahasa Indonesia.
        Jangan gunakan numbering atau bullet points, langsung tulis judulnya saja.";

        $result = $this->callGeminiAPI($prompt);

        if (!$result['success']) {
            return $result;
        }

        // Parse the text response into array of ideas
        $text = $result['data'];
        $lines = array_filter(array_map('trim', explode("\n", $text)));
        $ideas = [];
        foreach ($lines as $line) {
            // Remove numbering like "1.", "1)", "-", "*" etc
            $cleaned = preg_replace('/^[\d]+[\.\)]\s*|^[-\*]\s*/', '', $line);
            if (!empty($cleaned) && strlen($cleaned) > 10) {
                $ideas[] = $cleaned;
            }
        }

        // Limit to requested count
        $ideas = array_slice($ideas, 0, $count);

        return [
            'success' => true,
            'data' => [
                'ideas' => $ideas,
                'topic' => $topic
            ]
        ];
    }

    /**
     * Generate article outline
     */
    public function generateOutline(string $title, string $keyword = ''): array
    {
        $keywordContext = $keyword ? " dengan focus keyword: \"{$keyword}\"" : "";

        $prompt = "Buatkan outline artikel untuk judul: \"{$title}\"{$keywordContext}.
        
        Berikan outline dalam format text yang rapi dengan struktur heading dan sub-points.
        Gunakan format seperti:
        
        I. Pendahuluan
           - Point 1
           - Point 2
        
        II. Section Utama
           - Point 1
           - Point 2
        
        dst.
        
        Pastikan outline komprehensif dan SEO-friendly. Gunakan Bahasa Indonesia.";

        $result = $this->callGeminiAPI($prompt);

        if (!$result['success']) {
            return $result;
        }

        return [
            'success' => true,
            'data' => [
                'outline' => $result['data'],
                'title' => $title
            ]
        ];
    }

    /**
     * Generate full article content
     */
    public function generateArticle(string $title, string $keyword = '', string $outline = ''): array
    {
        $keywordContext = $keyword ? " Focus keyword: \"{$keyword}\"." : "";
        $outlineContext = $outline ? " Ikuti outline berikut: {$outline}" : "";

        $prompt = "Tulis artikel lengkap dengan judul: \"{$title}\".{$keywordContext}{$outlineContext}
        
        Persyaratan:
        - Minimal 600 kata
        - Gunakan heading H2 dan H3 yang relevan dalam format HTML
        - Paragraf pembuka yang menarik
        - Kesimpulan yang kuat
        - Gunakan Bahasa Indonesia yang baik dan benar
        - Format output dalam HTML (gunakan tag <h2>, <h3>, <p>, <ul>, <li>, dll)
        
        Langsung tulis artikel dalam format HTML tanpa markdown.";

        $result = $this->callGeminiAPI($prompt);

        if (!$result['success']) {
            return $result;
        }

        // Clean up the content - convert markdown to HTML if needed
        $content = $result['data'];
        $content = $this->convertToHtml($content);

        return [
            'success' => true,
            'data' => [
                'content' => $content,
                'title' => $title
            ]
        ];
    }

    /**
     * Generate full article content (for chatbot)
     */
    public function generateContent(string $title, string $outline = '', string $keywords = ''): array
    {
        return $this->generateArticle($title, $keywords, $outline);
    }

    /**
     * Improve existing content
     */
    public function improveContent(string $content, string $instructions = ''): array
    {
        $instructionContext = $instructions ? " Instruksi khusus: {$instructions}" : "";

        // Strip HTML for prompt but keep original for reference
        $plainContent = strip_tags($content);
        if (strlen($plainContent) > 2000) {
            $plainContent = substr($plainContent, 0, 2000) . '...';
        }

        $prompt = "Perbaiki dan tingkatkan artikel berikut:{$instructionContext}

        Konten saat ini:
        {$plainContent}

        Lakukan perbaikan:
        1. Perbaiki struktur heading (H2, H3) jika diperlukan
        2. Tingkatkan keterbacaan dan flow
        3. Perbaiki grammar dan ejaan
        4. Tambahkan transisi yang lebih baik antar paragraf
        5. Perkuat pembuka dan penutup jika ada
        
        Tulis ulang konten yang sudah diperbaiki dalam format HTML (gunakan tag <h2>, <h3>, <p>, <ul>, <li>, dll).
        Langsung tulis hasilnya tanpa penjelasan tambahan.";

        $result = $this->callGeminiAPI($prompt);

        if (!$result['success']) {
            return $result;
        }

        $improvedContent = $this->convertToHtml($result['data']);

        return [
            'success' => true,
            'data' => [
                'improved_content' => $improvedContent
            ]
        ];
    }

    /**
     * Generate meta description
     */
    public function generateMetaDescription(string $title, string $content = '', string $keyword = ''): array
    {
        $contentContext = $content ? "\nKonten: " . substr(strip_tags($content), 0, 500) : "";

        $prompt = "Buatkan meta description SEO untuk artikel dengan:
        Judul: {$title}{$contentContext}
        
        Persyaratan:
        - Panjang 120-160 karakter
        - Menarik dan mengundang klik
        - Ringkas dan informatif
        - Dalam Bahasa Indonesia
        
        Langsung tulis meta description-nya saja, tanpa penjelasan atau tanda kutip.";

        $result = $this->callGeminiAPI($prompt);

        if (!$result['success']) {
            return $result;
        }

        // Clean up the meta description
        $meta = trim($result['data']);
        $meta = trim($meta, '"\'');

        // Ensure it's not too long
        if (strlen($meta) > 160) {
            $meta = substr($meta, 0, 157) . '...';
        }

        return [
            'success' => true,
            'data' => [
                'meta_description' => $meta
            ]
        ];
    }

    /**
     * Generate headline variations
     */
    public function generateHeadlines(string $topic, string $keyword = '', int $count = 5): array
    {
        // Just use generateArticleIdeas for headlines
        return $this->generateArticleIdeas($topic . ' - fokus pada headline yang menarik', $count);
    }

    /**
     * Main method to call Gemini API
     */
    protected function callGeminiAPI(string $prompt): array
    {
        if (!$this->isConfigured()) {
            return [
                'success' => false,
                'message' => 'Gemini API key not configured. Please set GEMINI_API_KEY in .env file.'
            ];
        }

        try {
            $response = Http::timeout(60)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->post($this->apiUrl . '?key=' . $this->apiKey, [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.7,
                        'topK' => 40,
                        'topP' => 0.95,
                        'maxOutputTokens' => 8192,
                    ],
                    'safetySettings' => [
                        [
                            'category' => 'HARM_CATEGORY_HARASSMENT',
                            'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                        ],
                        [
                            'category' => 'HARM_CATEGORY_HATE_SPEECH',
                            'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                        ],
                        [
                            'category' => 'HARM_CATEGORY_SEXUALLY_EXPLICIT',
                            'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                        ],
                        [
                            'category' => 'HARM_CATEGORY_DANGEROUS_CONTENT',
                            'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                        ]
                    ]
                ]);

            if ($response->successful()) {
                $result = $response->json();

                // Extract text from response
                $text = $result['candidates'][0]['content']['parts'][0]['text'] ?? '';

                return [
                    'success' => true,
                    'data' => $text
                ];
            }

            Log::error('Gemini API Error', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            // Handle specific error codes
            $statusCode = $response->status();
            
            if ($statusCode === 429) {
                return [
                    'success' => false,
                    'message' => 'Batas penggunaan API telah tercapai (Rate Limit). Silakan tunggu beberapa menit dan coba lagi. Jika masalah berlanjut, hubungi administrator untuk upgrade kuota API.'
                ];
            }
            
            if ($statusCode === 401 || $statusCode === 403) {
                return [
                    'success' => false,
                    'message' => 'API key tidak valid atau tidak memiliki akses. Silakan periksa konfigurasi GEMINI_API_KEY.'
                ];
            }
            
            if ($statusCode >= 500) {
                return [
                    'success' => false,
                    'message' => 'Server Gemini sedang mengalami gangguan. Silakan coba lagi nanti.'
                ];
            }

            return [
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghubungi API (Error: ' . $statusCode . '). Silakan coba lagi.'
            ];
        } catch (\Exception $e) {
            Log::error('Gemini API Exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Convert markdown-style text to HTML
     */
    protected function convertToHtml(string $text): string
    {
        // Remove markdown code blocks if present
        $text = preg_replace('/```html?\s*/i', '', $text);
        $text = preg_replace('/```\s*/', '', $text);

        // If already has HTML tags, return as-is (with cleanup)
        if (preg_match('/<(h[1-6]|p|div|ul|ol|li)[^>]*>/i', $text)) {
            return trim($text);
        }

        // Convert markdown headings to HTML
        $text = preg_replace('/^### (.+)$/m', '<h3>$1</h3>', $text);
        $text = preg_replace('/^## (.+)$/m', '<h2>$1</h2>', $text);
        $text = preg_replace('/^# (.+)$/m', '<h1>$1</h1>', $text);

        // Convert bold and italic
        $text = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $text);
        $text = preg_replace('/\*(.+?)\*/', '<em>$1</em>', $text);

        // Convert line breaks to paragraphs
        $paragraphs = preg_split('/\n\s*\n/', $text);
        $html = '';
        foreach ($paragraphs as $para) {
            $para = trim($para);
            if (empty($para)) continue;

            // Skip if already has block-level HTML
            if (preg_match('/^<(h[1-6]|ul|ol|div)/i', $para)) {
                $html .= $para . "\n";
            } else {
                $html .= '<p>' . nl2br($para) . '</p>' . "\n";
            }
        }

        return trim($html);
    }

    /**
     * General chat - free conversation with AI
     */
    public function chat(string $message, string $context = ''): array
    {
        $systemPrompt = "Kamu adalah asisten penulis artikel yang cerdas dan membantu. 
Kamu ahli dalam SEO, penulisan konten, dan membantu penulis mengembangkan ide.
Jawab pertanyaan dengan natural, informatif, dan membantu.
Gunakan Bahasa Indonesia yang baik dan benar.
Jika user meminta sesuatu yang spesifik (seperti ide artikel, outline, atau konten), berikan dengan format yang rapi.";

        $fullPrompt = $systemPrompt . "\n\n";

        if (!empty($context)) {
            $fullPrompt .= "Konteks artikel yang sedang dikerjakan:\n{$context}\n\n";
        }

        $fullPrompt .= "User: {$message}\n\nAssistant:";

        $result = $this->callGeminiAPI($fullPrompt);

        if (!$result['success']) {
            return $result;
        }

        $response = $result['data'];

        // Convert markdown to HTML for better display
        $htmlResponse = $this->convertToHtml($response);

        return [
            'success' => true,
            'data' => [
                'response' => $htmlResponse,
                'raw' => $response
            ]
        ];
    }
}
