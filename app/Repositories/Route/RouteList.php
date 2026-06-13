<?php

namespace App\Repositories\Route;

use App\Models\Route;
use Illuminate\Http\Request;

class RouteList
{
    public function execute(Request $request)
    {
        $status = $request->input('status');

        return Route::query()
            ->when($status, fn($q) => $q->where('status', $status))
            ->get();
    }
}
