<?php

namespace App\Console\Commands;

use App\Ai\Agents\TestAgent;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('groq')]
#[Description('Command description')]
class TestCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $response = (new TestAgent)
            ->prompt('Qui est Lefa ??');

        $this->info($response->text);
    }
}
