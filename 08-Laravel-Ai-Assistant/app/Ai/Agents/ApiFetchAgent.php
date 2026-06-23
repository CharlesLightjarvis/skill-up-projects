<?php

namespace App\Ai\Agents;

use App\Ai\Tools\FetchRandomCatFact;
use App\Ai\Tools\SearchUsers;
use Laravel\Ai\Attributes\MaxSteps;
use Laravel\Ai\Attributes\Model;
use Laravel\Ai\Attributes\Provider;
use Laravel\Ai\Attributes\Timeout;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Enums\Lab;
use Laravel\Ai\Promptable;
use Stringable;

#[Provider(Lab::Ollama)]
#[Model('qwen3:1.7b')]
#[Timeout(120)]
#[MaxSteps(5)]
class ApiFetchAgent implements Agent, HasTools
{
    use Promptable;

    public function instructions(): Stringable|string
    {
        return <<<PROMPT
Tu es un agent Laravel AI SDK de test.

Quand l'utilisateur demande de tester une API externe, tu dois appeler le tool FetchRandomCatFact.
Ne fais pas semblant d'avoir appelé l'API.
Après l'appel du tool, réponds brièvement en français avec le résultat reçu.
PROMPT;
    }

    /**
     * @return Tool[]
     */
    public function tools(): iterable
    {
        return [
            new FetchRandomCatFact,
            new SearchUsers
        ];
    }
}