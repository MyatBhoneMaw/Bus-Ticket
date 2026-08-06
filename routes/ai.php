<?php


use App\Mcp\Servers\LaravelServer;
use Laravel\Mcp\Facades\Mcp;

// Mcp::web('/mcp/demo', WeatherServer::class);

// Mcp::local('weather', WeatherServer::class);

Mcp::local('laravel', LaravelServer::class);
