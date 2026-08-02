<?php

namespace App\Ai\Tools;

use App\Models\User;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;
use Stringable;

class SearchUsers implements Tool
{
    public function description(): Stringable|string
    {
        return 'CALL THIS TOOL when asked about users, user count, or anything related to the database. Returns real user data — never guess, always call this tool.';
    }

    public function handle(Request $request): Stringable|string
    {
        $limit = (int) ($request['limit'] ?? 3);
        $limit = max(1, min($limit, 10));

        $total = User::count();

        $users = User::query()
            ->select('id', 'name', 'email', 'created_at')
            ->latest()
            ->limit($limit)
            ->get()
            ->map(fn (User $user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'created_at' => $user->created_at?->toDateTimeString(),
            ])
            ->values()
            ->all();

        return json_encode([
            'total_users' => $total,
            'users_returned' => count($users),
            'recent_users' => $users,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'limit' => $schema->integer()->min(1)->max(10),
        ];
    }
}