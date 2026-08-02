<?php

namespace App\Ai\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\Http;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;
use Stringable;
use Throwable;

class FetchRandomCatFact implements Tool
{
    public function description(): Stringable|string
    {
        return 'CALL THIS TOOL to fetch a random cat fact from an external API. Use when asked about cats or fun facts.';
    }

    public function handle(Request $request): Stringable|string
    {
        try {
            $response = Http::timeout(10)
                ->acceptJson()
                ->get('https://catfact.ninja/fact');

            if (! $response->successful()) {
                return json_encode([
                    'ok' => false,
                    'error' => 'API request failed',
                    'status' => $response->status(),
                ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            }

            return json_encode([
                'ok' => true,
                'data' => $response->json(),
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            return json_encode([
                'ok' => false,
                'error' => $e->getMessage(),
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }
    }

    public function schema(JsonSchema $schema): array
    {
        // Groq rejects tools whose parameters schema has an empty `properties`
        // object (it serializes to a JSON array instead of `{}`), so this tool
        // exposes a harmless optional parameter to keep `properties` non-empty.
        return [
            'reason' => $schema->string()->description('Optional context for why this fact was requested.'),
        ];
    }
}