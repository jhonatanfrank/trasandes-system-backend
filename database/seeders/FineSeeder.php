<?php

namespace Database\Seeders;

use App\Models\Fine;
use App\Models\Vehicle;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FineSeeder extends Seeder
{
    public function run(): void
    {
        $vehicles = Vehicle::all();

        foreach ($vehicles as $vehicle) {
            Fine::firstOrCreate(
                ['vehicle_id' => $vehicle->id, 'descripcion' => 'Multa ejemplo'],
                [
                    'pagada' => rand(0, 1),
                    'monto' => rand(100, 1000)
                ]
            );
        }
    }
}
