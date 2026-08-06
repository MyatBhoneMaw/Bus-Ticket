<?php

namespace App\Mcp\Tools;

use App\Models\User;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Tool;

class ListUsers extends Tool
{
    public function handle(): Response
    {
        $users = User::query()
            ->select('name', 'email')
            ->limit(20)
            ->get();

        $text = "## User List\n\n";
        $text .= "| # | Name | Email |\n";
        $text .= "|---|---|---|\n";

        foreach ($users as $index => $user) {
            $number = $index + 1;

            $text .= "| {$number} | {$user->name} | {$user->email} |\n";
        }

        return Response::text($text);
    }
}
