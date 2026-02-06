<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// SEO Analysis Routes
Route::prefix('seo')->name('seo.')->group(function () {
    Route::post('/analyze', [App\Http\Controllers\SEO\SeoController::class, 'analyzeSeoScore'])->name('analyze');
    Route::post('/analyze-score', [App\Http\Controllers\SEO\SeoController::class, 'analyzeSeoScore'])->name('analyze.score');
    Route::post('/reliability', [App\Http\Controllers\SEO\SeoController::class, 'checkReliability'])->name('reliability');
    Route::post('/check-reliability', [App\Http\Controllers\SEO\SeoController::class, 'checkReliability'])->name('check.reliability');
    Route::post('/headline', [App\Http\Controllers\SEO\SeoController::class, 'analyzeHeadline'])->name('headline');
    Route::post('/analyze-headline', [App\Http\Controllers\SEO\SeoController::class, 'analyzeHeadline'])->name('analyze.headline');
    Route::post('/check-keyword', [App\Http\Controllers\SEO\SeoController::class, 'checkFocusKeyword'])->name('check.keyword');
    Route::post('/complete-analysis', [App\Http\Controllers\SEO\SeoController::class, 'completeAnalysis'])->name('complete.analysis');
    Route::get('/summary/{id}', [App\Http\Controllers\SEO\SeoController::class, 'getSeoSummary'])->name('summary');
});

// CKEditor Image Upload Route
Route::post('/upload/image', [App\Http\Controllers\Upload\CKEditorController::class, 'uploadImage'])->name('upload.image');
Route::post('/ckeditor/upload', [App\Http\Controllers\Upload\CKEditorController::class, 'uploadImage'])->name('ckeditor.upload');

// AI Generator Routes (Gemini)
Route::prefix('ai')->name('ai.')->group(function () {
    Route::get('/status', [App\Http\Controllers\AI\AIGeneratorController::class, 'checkStatus'])->name('status');
    Route::post('/generate-ideas', [App\Http\Controllers\AI\AIGeneratorController::class, 'generateIdeas'])->name('generate.ideas');
    Route::post('/generate-outline', [App\Http\Controllers\AI\AIGeneratorController::class, 'generateOutline'])->name('generate.outline');
    Route::post('/generate-content', [App\Http\Controllers\AI\AIGeneratorController::class, 'generateContent'])->name('generate.content');
    Route::post('/improve-content', [App\Http\Controllers\AI\AIGeneratorController::class, 'improveContent'])->name('improve.content');
    Route::post('/generate-meta', [App\Http\Controllers\AI\AIGeneratorController::class, 'generateMeta'])->name('generate.meta');
    Route::post('/chat', [App\Http\Controllers\AI\AIGeneratorController::class, 'chat'])->name('chat');
});
