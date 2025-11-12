<?php

namespace Database\Seeders;

use App\Models\Route;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RouteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Route::create([
            'program_id' => 1,
            'start_point' => 'Benteng Kuto Besak',
            'end_point' => 'Pasar 16 Ilir',
            'route_coordinates' => json_encode([
                ['lat' => -2.9911, 'lng' => 104.7568],
                ['lat' => -2.9915, 'lng' => 104.7579],
                ['lat' => -2.9920, 'lng' => 104.7587],
            ]),
        ]);

        Route::create([
            'program_id' => 2, 
            'start_point' => 'Museum Sultan Mahmud Badaruddin II',
            'end_point' => 'Jembatan Ampera',
            'route_coordinates' => json_encode([
                ['lat' => -2.9902, 'lng' => 104.7600],
                ['lat' => -2.9908, 'lng' => 104.7612],
                ['lat' => -2.9913, 'lng' => 104.7621],
            ]),
        ]);
    }
}
