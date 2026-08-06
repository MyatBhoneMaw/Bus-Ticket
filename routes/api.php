<?php

use App\Http\Controllers\RouteController;
use App\Mcp\Servers\WeatherServer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    $user = User::query()->latest()->get();
    return [
        'data' => $user
    ];
});

Route::prefix('routes')->group(function () {
    Route::get('/', [RouteController::class, 'index']);
    Route::post('/', [RouteController::class, 'store']);
    Route::get('/{id}', [RouteController::class, 'show']);
});

// Route::get('ai', WeatherServer::class);
