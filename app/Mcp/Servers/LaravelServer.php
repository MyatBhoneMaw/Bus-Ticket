<?php

namespace App\Mcp\Servers;


use App\Mcp\Tools\ListUsers;
use Laravel\Mcp\Server;

class LaravelServer extends Server
{
    /**
     * The tools registered with this MCP server.
     *
     * @var array<int, class-string<\Laravel\Mcp\Server\Tool>>
     */
    protected array $tools = [
        ListUsers::class,
    ];
}
