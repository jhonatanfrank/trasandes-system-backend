<?php

namespace Database\Seeders;

use App\Models\Expense;
use App\Models\Trip;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExpenseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $trips = Trip::all();

        foreach ($trips as $trip) {
            // Crear 3 gastos por viaje
            for ($i = 1; $i <= rand(1, 23); $i++) {
                Expense::create([
                    'trip_id' => $trip->id,
                    'descripcion' => 'Gasto ' . $i,
                    'precio' => rand(50, 500) + rand(0, 99) / 100, // precio aleatorio con decimales
                ]);
            }
        }
    }
}
