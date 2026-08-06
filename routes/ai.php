<?php

use App\Mcp\Servers\WeatherServer;
use Laravel\Mcp\Facades\Mcp;

// Mcp::web('/mcp/demo', WeatherServer::class);

Mcp::local('weather', WeatherServer::class);
