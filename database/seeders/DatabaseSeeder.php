<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Llamar a todos los seeders que creamos
        $this->call([
            PermissionsDemoSeeder::class,
            VehicleSeeder::class,
            CarBodySeeder::class,
            DriverSeeder::class,  // debe ejecutarse después de UserSeeder
            SoatSeeder::class,
            FineSeeder::class,
            TripSeeder::class,    // al final, solo cuando existan drivers, vehicles y car bodies
            ExpenseSeeder::class,
        ]);
    }
}
