<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OpenRouterService
{
    private string $apiKey;
    private string $model;
    private string $baseUrl = 'https://openrouter.ai/api/v1';

    public function __construct()
    {
        $this->apiKey = config('services.openrouter.key');
        $this->model  = config('services.openrouter.model', 'google/gemma-3-27b-it:free');
    }

    /**
     * Free models to try in order when the primary is rate-limited.
     * All are available on OpenRouter's free tier.
     */
    private array $fallbackModels = [
        'google/gemma-3-27b-it:free',
        'mistralai/mistral-7b-instruct:free',
        'qwen/qwen3-8b:free',
        'microsoft/phi-3-mini-128k-instruct:free',
    ];

    /**
     * Send a prompt to OpenRouter and return the raw text response.
     * Automatically tries fallback free models when the primary is rate-limited.
     */
    public function generate(string $prompt, int $maxRetries = 1): ?string
    {
        $url = "{$this->baseUrl}/chat/completions";

        // Build the model queue: primary first, then fallbacks (excluding primary if already there)
        $queue = array_unique(array_merge([$this->model], $this->fallbackModels));

        foreach ($queue as $model) {
            for ($attempt = 0; $attempt <= $maxRetries; $attempt++) {
                try {
                    $http = Http::timeout(30)
                        ->withToken($this->apiKey)
                        ->withHeaders([
                            'HTTP-Referer' => config('app.url', 'http://localhost'),
                            'X-Title'      => config('app.name', 'HireFlow'),
                        ]);

                    // On local XAMPP, curl lacks a CA bundle — skip SSL verification
                    if (app()->environment('local')) {
                        $http = $http->withOptions(['verify' => false]);
                    }

                    $response = $http->post($url, [
                        'model'    => $model,
                        'messages' => [
                            ['role' => 'user', 'content' => $prompt],
                        ],
                        'temperature' => 0.2,
                        'max_tokens'  => 2048,
                    ]);

                    if ($response->successful()) {
                        return $response->json('choices.0.message.content');
                    }

                    // 429 (rate limit) or 404 (data policy / no endpoint) — try next fallback
                    if (in_array($response->status(), [429, 404])) {
                        Log::info('OpenRouter model unavailable, trying next fallback', [
                            'model'  => $model,
                            'status' => $response->status(),
                        ]);
                        break; // skip retries for this model, move to next
                    }

                    Log::warning('OpenRouter API error', [
                        'status'  => $response->status(),
                        'model'   => $model,
                        'message' => $response->json('error.message'),
                    ]);

                    return null;
                } catch (\Throwable $e) {
                    Log::error('OpenRouter request failed', ['error' => $e->getMessage(), 'model' => $model]);
                    if ($attempt === $maxRetries) break;
                    sleep(2 ** $attempt);
                }
            }
        }

        Log::warning('OpenRouter: all models exhausted, returning null');
        return null;
    }

    /**
     * Send a prompt expecting a JSON response. Strips markdown fences if present.
     */
    public function generateJson(string $prompt): ?array
    {
        $text = $this->generate($prompt);
        if ($text === null) return null;

        // Strip ```json ... ``` or ``` ... ``` wrappers LLMs sometimes add
        $text = preg_replace('/^```(?:json)?\s*/i', '', trim($text));
        $text = preg_replace('/\s*```$/', '', $text);

        $decoded = json_decode(trim($text), true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            Log::warning('OpenRouter returned invalid JSON', ['raw' => $text]);
            return null;
        }

        return $decoded;
    }
}
