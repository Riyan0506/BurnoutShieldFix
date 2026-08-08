<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class TranslationService
{
    private string $apiKey;
    private string $model;
    private string $baseUrl = 'https://generativelanguage.googleapis.com/v1beta/models';

    public function __construct()
    {
        $this->apiKey = config('services.gemini.key', '');
        $this->model  = config('services.gemini.model', 'gemini-2.0-flash');
    }

    /**
     * Translate text to target locale using Gemini.
     * Results are cached for 30 days.
     *
     * @param string $text The text to translate
     * @param string $targetLocale Target locale code (e.g., 'id')
     * @param string $sourceLocale Source locale code (default: 'en')
     * @return string Translated text or original if translation fails
     */
    public function translate(string $text, string $targetLocale = 'id', string $sourceLocale = 'en'): string
    {
        // Don't translate if already in target locale or empty
        if ($sourceLocale === $targetLocale || empty(trim($text))) {
            return $text;
        }

        // Generate cache key
        $cacheKey = 'translation:' . md5("{$sourceLocale}:{$targetLocale}:{$text}");

        // Check cache first
        $cached = Cache::get($cacheKey);
        if ($cached !== null) {
            return $cached;
        }

        // Skip very long texts
        if (strlen($text) > 2000) {
            Log::warning('TranslationService: Text too long, skipping', ['length' => strlen($text)]);
            return $text;
        }

        // Translate using Gemini
        $translated = $this->callGeminiTranslate($text, $targetLocale);

        // Cache for 30 days
        if ($translated !== $text) {
            Cache::put($cacheKey, $translated, now()->addDays(30));
        }

        return $translated;
    }

    /**
     * Translate an array of texts.
     *
     * @param array $texts Array of strings to translate
     * @param string $targetLocale Target locale code
     * @param string $sourceLocale Source locale code
     * @return array Translated texts with same keys
     */
    public function translateMany(array $texts, string $targetLocale = 'id', string $sourceLocale = 'en'): array
    {
        $results = [];
        foreach ($texts as $key => $text) {
            $results[$key] = $this->translate($text, $targetLocale, $sourceLocale);
        }
        return $results;
    }

    /**
     * Call Gemini API to translate text.
     */
    private function callGeminiTranslate(string $text, string $targetLocale): string
    {
        $languageMap = [
            'id' => 'Indonesian',
            'en' => 'English',
            'ms' => 'Malay',
            'zh' => 'Chinese',
            'ja' => 'Japanese',
            'ko' => 'Korean',
            'es' => 'Spanish',
            'fr' => 'French',
            'de' => 'German',
        ];

        $targetLanguage = $languageMap[$targetLocale] ?? ucfirst($targetLocale);

        $prompt = "Translate the following text to {$targetLanguage}. Return ONLY the translated text, no quotes, no explanation, no markdown. Keep the same tone (formal/informal) and preserve any special characters or formatting.\n\nText: {$text}";

        try {
            $response = Http::timeout(15)
                ->post("{$this->baseUrl}/{$this->model}:generateContent?key={$this->apiKey}", [
                    'contents' => [
                        ['parts' => [['text' => $prompt]]]
                    ],
                    'generationConfig' => [
                        'temperature'     => 0.3,
                        'maxOutputTokens' => 1024,
                    ],
                ]);

            if (!$response->successful()) {
                Log::warning('TranslationService: Gemini API error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                return $text;
            }

            $translated = trim($response->json('candidates.0.content.parts.0.text', ''));

            if (empty($translated)) {
                Log::warning('TranslationService: Empty response from Gemini');
                return $text;
            }

            // Clean up any markdown quotes
            $translated = preg_replace('/^["\'](.*)["\']$/s', '$1', $translated);

            Log::info('TranslationService: Translated successfully', [
                'original_length' => strlen($text),
                'translated_length' => strlen($translated),
            ]);

            return $translated;

        } catch (\Exception $e) {
            Log::error('TranslationService: Exception', [
                'message' => $e->getMessage(),
            ]);
            return $text;
        }
    }

    /**
     * Check if translation service is available.
     */
    public function isAvailable(): bool
    {
        return !empty($this->apiKey);
    }
}
