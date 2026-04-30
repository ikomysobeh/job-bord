<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    private string $apiKey;
    private string $model;
    private string $baseUrl = 'https://generativelanguage.googleapis.com/v1beta/models';

    public function __construct()
    {
        $this->apiKey = config('services.gemini.key');
        $this->model  = config('services.gemini.model', 'gemini-2.0-flash');
    }

    /**
     * Send a prompt to Gemini and return the raw text response.
     */
    public function generate(string $prompt, int $maxRetries = 2): ?string
    {
        $url = "{$this->baseUrl}/{$this->model}:generateContent?key={$this->apiKey}";

        for ($attempt = 0; $attempt <= $maxRetries; $attempt++) {
            try {
                $http = Http::timeout(30);

                // On local XAMPP, curl lacks a CA bundle — skip SSL verification
                if (app()->environment('local')) {
                    $http = $http->withOptions(['verify' => false]);
                }

                $response = $http->post($url, [
                    'contents' => [
                        ['parts' => [['text' => $prompt]]],
                    ],
                    'generationConfig' => [
                        'temperature'     => 0.2,
                        'maxOutputTokens' => 2048,
                    ],
                ]);

                if ($response->successful()) {
                    $text = $response->json('candidates.0.content.parts.0.text');
                    return $text;
                }

                // 429 / 503 — rate limit, honour the retryDelay from the response
                if (in_array($response->status(), [429, 503]) && $attempt < $maxRetries) {
                    $delaySecs = $this->parseRetryDelay($response->json());
                    // Cap at 60 s so we don't block forever on exhausted daily quotas
                    $delaySecs = min($delaySecs, 60);
                    if ($delaySecs > 0) {
                        sleep($delaySecs);
                    }
                    continue;
                }

                Log::warning('Gemini API error', [
                    'status' => $response->status(),
                    'model'  => $this->model,
                    // Omit body to avoid leaking key via reflected URL in error messages
                    'message' => $response->json('error.message'),
                ]);

                return null;
            } catch (\Throwable $e) {
                Log::error('Gemini request failed', ['error' => $e->getMessage(), 'model' => $this->model]);
                if ($attempt === $maxRetries) return null;
                sleep(2 ** $attempt);
            }
        }

        return null;
    }

    /**
     * Parse the retryDelay seconds from a Gemini 429/503 response body.
     * Falls back to exponential back-off if not present.
     */
    private function parseRetryDelay(?array $body): int
    {
        // Google returns retryDelay as "Xs" string inside details
        $details = $body['error']['details'] ?? [];
        foreach ($details as $detail) {
            if (($detail['@type'] ?? '') === 'type.googleapis.com/google.rpc.RetryInfo') {
                $raw = $detail['retryDelay'] ?? '';
                // Format is "19s" or "1.917339156s"
                if (preg_match('/^(\d+(?:\.\d+)?)s?$/i', (string) $raw, $m)) {
                    return (int) ceil((float) $m[1]);
                }
            }
        }
        return 3; // default back-off
    }

    /**
     * Send a prompt expecting a JSON response. Strips markdown fences if present.
     */
    public function generateJson(string $prompt): ?array
    {
        $text = $this->generate($prompt);
        if ($text === null) return null;

        // Strip ```json ... ``` or ``` ... ``` wrappers Gemini sometimes adds
        $text = preg_replace('/^```(?:json)?\s*/i', '', trim($text));
        $text = preg_replace('/\s*```$/', '', $text);

        $decoded = json_decode(trim($text), true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            Log::warning('Gemini returned invalid JSON', ['raw' => $text]);
            return null;
        }

        return $decoded;
    }
}
