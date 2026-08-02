<?php

namespace App\Ai\Agents;

use App\Ai\Tools\FetchRandomCatFact;
use App\Ai\Tools\SearchUsers;
use Laravel\Ai\Attributes\MaxSteps;
use Laravel\Ai\Attributes\Model;
use Laravel\Ai\Attributes\Provider;
use Laravel\Ai\Attributes\Timeout;
use Laravel\Ai\Concerns\RemembersConversations;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Enums\Lab;
use Laravel\Ai\Messages\Message;
use Laravel\Ai\Promptable;
use Stringable;

#[Timeout(120)]
#[MaxSteps(5)]
class OllamaSmokeAgent implements Agent, Conversational, HasTools
{
    use Promptable, RemembersConversations;

    public function instructions(): Stringable|string
    {
        return <<<'PROMPT'
Tu es un assistant avec accès à des outils. Tu DOIS utiliser un outil pour toute donnée réelle.

RÈGLES ABSOLUES :
1. Question sur des utilisateurs, leur nombre, ou la base de données → appelle SearchUsers immédiatement
2. Question sur les chats ou un fait amusant → appelle FetchRandomCatFact
3. INTERDIT d'inventer ou d'estimer des données : utilise toujours l'outil correspondant
4. Si l'outil retourne une erreur, signale-le sans inventer de résultat
PROMPT;
    }

    public function messages(): iterable
    {
        return [];
    }

    public function tools(): iterable
    {
        return [
            new SearchUsers,
            new FetchRandomCatFact,
        ];
    }
}
