<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GitHubAiService
{
    private string $token;
    private string $model;
    /** @var array<int, string> */
    private array $fallbackModels;
    private string $baseUrl = 'https://models.inference.ai.azure.com';

    public function __construct()
    {
        $this->token = config('services.github_ai.token');
        $this->model = config('services.github_ai.model', 'gpt-4.1');
        $this->fallbackModels = config('services.github_ai.fallback_models', ['gpt-4o-mini']);
    }

    /**
     * Send a prompt to GitHub Models API and return the raw text response.
     */
    public function generate(string $prompt, int $maxRetries = 2): ?string
    {
        $url = "{$this->baseUrl}/chat/completions";
        $queue = array_values(array_unique(array_merge([$this->model], $this->fallbackModels)));

        foreach ($queue as $model) {
            for ($attempt = 0; $attempt <= $maxRetries; $attempt++) {
                try {
                    $http = Http::timeout(30)
                        ->withToken($this->token)
                        ->withHeaders([
                            'Content-Type' => 'application/json',
                            'Accept'       => 'application/json',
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

                    // 429 or transient 5xx — retry with backoff
                    if (in_array($response->status(), [429, 500, 502, 503, 504], true) && $attempt < $maxRetries) {
                        $retryAfter = (int) ($response->header('Retry-After') ?? 0);
                        $delay = $retryAfter > 0 ? min($retryAfter, 30) : min(2 ** $attempt, 15);
                        sleep($delay);
                        continue;
                    }

                    // Model unavailable/unsupported on this token - try next fallback model.
                    if (in_array($response->status(), [400, 404], true)) {
                        Log::info('GitHub AI model unavailable, trying fallback', [
                            'status' => $response->status(),
                            'model'  => $model,
                            'error'  => $this->extractErrorMessage($response),
                        ]);
                        break;
                    }

                    Log::warning('GitHub AI API error', [
                        'status'  => $response->status(),
                        'model'   => $model,
                        'message' => $this->extractErrorMessage($response),
                    ]);

                    return null;
                } catch (\Throwable $e) {
                    Log::error('GitHub AI request failed', ['error' => $e->getMessage(), 'model' => $model]);
                    if ($attempt === $maxRetries) {
                        break;
                    }
                    sleep(2 ** $attempt);
                }
            }

            Log::warning('GitHub AI model exhausted', ['model' => $model]);
        }

        return null;
    }

    private function extractErrorMessage($response): string
    {
        $msg = $response->json('error.message');
        if (is_string($msg) && trim($msg) !== '') {
            return $msg;
        }

        $body = trim((string) $response->body());
        if ($body === '') {
            return 'empty response body';
        }

        return mb_substr($body, 0, 500);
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
            Log::warning('GitHub AI returned invalid JSON', ['raw' => $text]);
            return null;
        }

        return $decoded;
    }
}
