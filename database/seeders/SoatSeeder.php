<?php

namespace Database\Seeders;

use App\Models\Soat;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SoatSeeder extends Seeder
{
    public function run(): void
    {
        $vehicles = Vehicle::all();

        foreach ($vehicles as $vehicle) {
            Soat::firstOrCreate(
                ['vehicle_id' => $vehicle->id],
                [
                    'fecha_vencimiento' => Carbon::now()->addYear()->toDateString(),
                    'dias_vencidos' => 0,
                    'estado' => 'vigente'
                ]
            );
        }
    }
}
