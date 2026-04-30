<?php

namespace App\Services;

use App\Models\CandidateProfile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Smalot\PdfParser\Parser;

class AiResumeParserService
{
    public function __construct(private GitHubAiService $gemini) {}

    /**
     * Parse a resume file and return structured data.
     */
    public function parse(CandidateProfile $profile): ?array
    {
        if (!$profile->resume_path) {
            return null;
        }

        $text = $this->extractText($profile->resume_path);
        if (!$text) {
            Log::warning('AiResumeParser: could not extract text', ['profile' => $profile->id]);
            return null;
        }

        $prompt = <<<PROMPT
You are a resume parser. Extract structured information from the following resume text.

Return ONLY valid JSON with this exact structure — no explanation, no markdown fences:
{
  "skills": ["skill1", "skill2", ...],
  "experience_years": <integer>,
  "education": [
    {"degree": "...", "field": "...", "institution": "...", "year": <integer or null>}
  ]
}

Rules:
- "skills" should be a flat list of technical and soft skills (max 20).
- "experience_years" is your best estimate of total professional experience (0 if unclear).
- "education" lists each qualification found.

Resume text:
---
{$text}
---
PROMPT;

        return $this->gemini->generateJson($prompt);
    }

    private function extractText(string $resumePath): ?string
    {
        try {
            $absolutePath = Storage::path($resumePath);
            if (!file_exists($absolutePath)) {
                return null;
            }

            $extension = strtolower(pathinfo($absolutePath, PATHINFO_EXTENSION));

            if ($extension === 'pdf') {
                $parser = new Parser();
                $pdf    = $parser->parseFile($absolutePath);
                return $pdf->getText();
            }

            // Plain text or .doc fallback — read raw
            return file_get_contents($absolutePath) ?: null;
        } catch (\Throwable $e) {
            Log::error('AiResumeParser: text extraction failed', ['error' => $e->getMessage()]);
            return null;
        }
    }
}
