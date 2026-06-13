<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class Bus extends Model
{
    use HasUlids;

    protected $fillable = [
        'route_id',
        'bus_number',
        'bus_type',
        'driver_id',
        'assistant_id',
    ];

    public function routes()
    {
        return $this->belongsTo(Route::class);
    }
}
