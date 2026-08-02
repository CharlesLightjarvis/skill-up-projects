<?php

namespace App\Console\Commands;

use App\Ai\Agents\OllamaSmokeAgent;
use Illuminate\Console\Command;
use Throwable;

class AiOllamaSmoke extends Command
{
    protected $signature = 'ai
        {prompt=Liste les 3 derniers utilisateurs.}';

    protected $description = 'Teste Ollama via Laravel AI SDK avec un tool DB users';

    public function handle(): int
    {
        try {
            $prompt = (string) $this->argument('prompt');

            $response = (new OllamaSmokeAgent)->prompt($prompt);

            $this->newLine();
            $this->info('Réponse :');
            $this->line((string) $response);

            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->error('Échec du test Laravel AI SDK.');
            $this->line($e->getMessage());

            return self::FAILURE;
        }
    }
}
