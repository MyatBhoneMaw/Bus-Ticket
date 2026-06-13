<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    use HasUlids;

    protected $fillable = [
        'from_city',
        'to_city',
        'duration',
        'status',
        'arrival_date'
    ];

    public function buses()
    {
        return $this->hasMany(Bus::class, 'route_id');
    }
}
