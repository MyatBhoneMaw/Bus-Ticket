<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    $user = User::query()->latest()->get();
    return [
        'data' => $user
    ];
});

Route::prefix('route')->group(function () {
    // Route::get('bus', [BusController::class])
});
