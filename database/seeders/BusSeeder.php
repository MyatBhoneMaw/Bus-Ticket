<?php

namespace Database\Seeders;

use App\Models\Bus;
use App\Models\Route;
use Illuminate\Database\Seeder;

class BusSeeder extends Seeder
{
    public function run(): void
    {
        $routes = Route::all();

        foreach ($routes as $route) {
            Bus::create([
                'route_id' => $route->id,
                'bus_number' => 'BUS-' . rand(1001, 9999),
                'bus_type' => 'VIP',
                'driver_id' => null,
                'assistant_id' => null,
            ]);

            Bus::create([
                'route_id' => $route->id,
                'bus_number' => 'BUS-' . rand(1001, 9999),
                'bus_type' => 'Express',
                'driver_id' => null,
                'assistant_id' => null,
            ]);
        }
    }
}
