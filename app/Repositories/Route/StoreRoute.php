<?php

namespace App\Repositories\Route;

use App\Models\Route;
use Illuminate\Http\Request;

class StoreRoute
{
    // Repository
    public function create(array $data)
    {
        return Route::create($data);
    }
}
