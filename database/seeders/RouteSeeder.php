<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RouteSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('routes')->insert([
            [
                'id' => (string) Str::ulid(),
                'from_city' => 'Yangon',
                'to_city' => 'Mandalay',
                'duration' => '8 Hours',
                'status' => 'active',
                'arrival_date' => now()->addDay(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => (string) Str::ulid(),
                'from_city' => 'Yangon',
                'to_city' => 'Bago',
                'duration' => '2 Hours',
                'status' => 'active',
                'arrival_date' => now()->addDays(2),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => (string) Str::ulid(),
                'from_city' => 'Mandalay',
                'to_city' => 'Naypyidaw',
                'duration' => '4 Hours',
                'status' => 'active',
                'arrival_date' => now()->addDays(3),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => (string) Str::ulid(),
                'from_city' => 'Naypyidaw',
                'to_city' => 'Yangon',
                'duration' => '5 Hours',
                'status' => 'inactive',
                'arrival_date' => now()->addDays(4),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
