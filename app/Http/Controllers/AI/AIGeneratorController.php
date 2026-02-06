<?php

namespace App\Http\Controllers\AI;

use App\Http\Controllers\Controller;
use App\Services\AI\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AIGeneratorController extends Controller
{
    protected $geminiService;

    public function __construct(GeminiService $geminiService)
    {
        $this->geminiService = $geminiService;
    }

    /**
     * Check if AI is configured
     */
    public function checkStatus()
    {
        return response()->json([
            'success' => true,
            'configured' => $this->geminiService->isConfigured()
        ]);
    }

    /**
     * Alias for checkStatus
     */
    public function status()
    {
        return $this->checkStatus();
    }

    /**
     * Generate article ideas
     */
    public function generateIdeas(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'topic' => 'required|string|min:3|max:200',
            'count' => 'nullable|integer|min:1|max:10'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $topic = $request->input('topic');
        $count = $request->input('count', 5);

        $result = $this->geminiService->generateArticleIdeas($topic, $count);

        return response()->json($result);
    }

    /**
     * Generate article outline
     */
    public function generateOutline(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|min:5|max:200',
            'keyword' => 'nullable|string|max:100'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $title = $request->input('title');
        $keyword = $request->input('keyword') ?? '';

        $result = $this->geminiService->generateOutline($title, $keyword);

        return response()->json($result);
    }

    /**
     * Generate full article
     */
    public function generateArticle(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|min:5|max:200',
            'keyword' => 'nullable|string|max:100',
            'outline' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $title = $request->input('title');
        $keyword = $request->input('keyword') ?? '';
        $outline = $request->input('outline') ?? '';

        $result = $this->geminiService->generateArticle($title, $keyword, $outline);

        return response()->json($result);
    }

    /**
     * Generate full article content (alias)
     */
    public function generateContent(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|min:3|max:200',
            'outline' => 'nullable|string',
            'keywords' => 'nullable|string|max:200'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $title = $request->input('title');
        $outline = $request->input('outline') ?? '';
        $keywords = $request->input('keywords') ?? '';

        $result = $this->geminiService->generateContent($title, $outline, $keywords);

        return response()->json($result);
    }

    /**
     * Improve existing content
     */
    public function improveContent(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'content' => 'required|string|min:20',
            'instructions' => 'nullable|string|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $content = $request->input('content');
        $instructions = $request->input('instructions') ?? 'Perbaiki kualitas tulisan, SEO, dan keterbacaan';

        $result = $this->geminiService->improveContent($content, $instructions);

        return response()->json($result);
    }

    /**
     * Generate meta descriptions
     */
    public function generateMetaDescription(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|min:5|max:200',
            'content' => 'required|string|min:50',
            'keyword' => 'nullable|string|max:100'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $title = $request->input('title');
        $content = $request->input('content');
        $keyword = $request->input('keyword') ?? '';

        $result = $this->geminiService->generateMetaDescription($title, $content, $keyword);

        return response()->json($result);
    }

    /**
     * Generate meta description (simplified for chatbot)
     */
    public function generateMeta(Request $request)
    {
        $title = $request->input('title') ?? '';
        $content = $request->input('content') ?? '';

        if (empty($title) && empty($content)) {
            return response()->json([
                'success' => false,
                'message' => 'Mohon isi judul atau konten artikel terlebih dahulu'
            ], 422);
        }

        $result = $this->geminiService->generateMetaDescription($title, $content);

        return response()->json($result);
    }

    /**
     * Generate headline variations
     */
    public function generateHeadlines(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'topic' => 'required|string|min:3|max:200',
            'keyword' => 'nullable|string|max:100',
            'count' => 'nullable|integer|min:1|max:10'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $topic = $request->input('topic');
        $keyword = $request->input('keyword') ?? '';
        $count = $request->input('count') ?? 5;

        $result = $this->geminiService->generateHeadlines($topic, $keyword, $count);

        return response()->json($result);
    }

    /**
     * General chat with AI (free conversation)
     */
    public function chat(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'message' => 'required|string|min:1|max:2000',
            'context' => 'nullable|string|max:5000'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $message = $request->input('message');
        $context = $request->input('context') ?? '';

        $result = $this->geminiService->chat($message, $context);

        return response()->json($result);
    }
}
