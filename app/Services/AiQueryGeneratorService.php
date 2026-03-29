<?php 

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Throwable;

class AiQueryGeneratorService
{
    private string $openAiUrl = 'https://api.openai.com/v1/chat/completions';
    
    public function generateQueries(string $category, int $limit = 10): array
    {
        try {
            $response = Http::withToken(config('services.openai.api_key'))
                ->timeout(30)
                ->post($this->openAiUrl, [
                    'model' => config('services.openai.model'),
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'You are a precise assistant that generates structured educational YouTube playlist search queries and always responds with valid JSON only.',
                        ],
                        [
                            'role' => 'user',
                            'content' => $this->buildPrompt($category, $limit),
                        ],
                    ],
                ]);

            if ($response->failed()) {
                return $this->fallbackQueries($category, $limit);
            }

            $content = data_get($response->json(), 'choices.0.message.content');

            return $this->parseQueries($content, $category, $limit);
        } catch (Throwable $e) {
            return $this->fallbackQueries($category, $limit);
        }
    }

    protected function buildPrompt(string $category, int $limit): string
    {
        return <<<PROMPT
            You are an AI assistant that generates structured educational YouTube playlist search queries.

            Generate {$limit} search queries for the following category:

            Category: {$category}

            Return ONLY valid JSON and do not wrap the JSON in markdown or code blocks.

            Use this exact JSON structure:

            {
                "queries": [
                    "string"
                ]
            }

            Rules:
            - Generate realistic educational course-style search queries suitable for YouTube playlist search.
            - Focus on complete courses, beginner to advanced learning paths, tutorials, bootcamps, and masterclasses.
            - Queries must be specific, useful, and natural for searching YouTube playlists.
            - Do not return duplicate queries.
            - Do not include explanations, numbering, or extra text.
            - Do not include markdown or code fences.
            - Keep each query concise and relevant to the category.
            - The response must be ONLY valid JSON.
        PROMPT;
    }

    protected function parseQueries(?string $content, string $category, int $limit): array
    {
        if (blank($content)) {
            return $this->fallbackQueries($category, $limit);
        }

        $cleanedContent = trim($content);
        $cleanedContent = preg_replace('/^```json\s*|^```\s*|```$/m', '', $cleanedContent);

        $decoded = json_decode($cleanedContent, true);

        if (! is_array($decoded) || ! isset($decoded['queries']) || ! is_array($decoded['queries'])) {
            return $this->fallbackQueries($category, $limit);
        }

        $queries = collect($decoded['queries'])
            ->filter(fn ($item) => is_string($item) && filled(trim($item)))
            ->map(fn ($item) => trim($item))
            ->map(fn ($item) => preg_replace('/\s+/', ' ', $item))
            ->unique(fn ($item) => mb_strtolower($item))
            ->take($limit)
            ->values()
            ->all();

        return empty($queries)
            ? $this->fallbackQueries($category, $limit)
            : $queries;
    }

    protected function fallbackQueries(string $category, int $limit): array
    {
        return collect([
            "{$category} full course",
            "{$category} complete course",
            "{$category} for beginners",
            "{$category} tutorial",
            "{$category} bootcamp",
            "{$category} masterclass",
            "learn {$category}",
            "{$category} crash course",
            "{$category} training",
            "best {$category} course",
        ])
            ->unique(fn ($item) => mb_strtolower($item))
            ->take($limit)
            ->values()
            ->all();
    }
}