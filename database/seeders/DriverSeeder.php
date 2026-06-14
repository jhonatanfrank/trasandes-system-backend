<?php

namespace Database\Seeders;

use App\Models\Driver;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DriverSeeder extends Seeder
{
    public function run(): void
    {
        $drivers = [
            // 🔴 VENCIDOS
            [
                'user_id' => 3,
                'licencia' => 'Clase A',
                'numero_licencia' => 'LIC1001',
                'vencimiento_licencia' => now()->subDays(10),
                'estado_conductor' => 'Activo'
            ],
            [
                'user_id' => 4,
                'licencia' => 'Clase B',
                'numero_licencia' => 'LIC1002',
                'vencimiento_licencia' => now()->subMonths(2),
                'estado_conductor' => 'Inactivo'
            ],

            // 🟠 POR VENCER (0 - 30 días)
            [
                'user_id' => 5,
                'licencia' => 'Clase A',
                'numero_licencia' => 'LIC1003',
                'vencimiento_licencia' => now()->addDays(5),
                'estado_conductor' => 'Activo'
            ],
            [
                'user_id' => 6,
                'licencia' => 'Clase B',
                'numero_licencia' => 'LIC1004',
                'vencimiento_licencia' => now()->addDays(12),
                'estado_conductor' => 'Activo'
            ],
            [
                'user_id' => 7,
                'licencia' => 'Clase A',
                'numero_licencia' => 'LIC1005',
                'vencimiento_licencia' => now()->addDays(25),
                'estado_conductor' => 'Activo'
            ],

            // 🟡 INTERMEDIO (30 - 60 días)
            [
                'user_id' => 8,
                'licencia' => 'Clase C',
                'numero_licencia' => 'LIC1006',
                'vencimiento_licencia' => now()->addDays(40),
                'estado_conductor' => 'Activo'
            ],
            [
                'user_id' => 9,
                'licencia' => 'Clase B',
                'numero_licencia' => 'LIC1007',
                'vencimiento_licencia' => now()->addDays(55),
                'estado_conductor' => 'Activo'
            ],

            // 🟢 VIGENTES (60+ días)
            [
                'user_id' => 10,
                'licencia' => 'Clase A',
                'numero_licencia' => 'LIC1008',
                'vencimiento_licencia' => now()->addMonths(6),
                'estado_conductor' => 'Activo'
            ],
            [
                'user_id' => 11,
                'licencia' => 'Clase B',
                'numero_licencia' => 'LIC1009',
                'vencimiento_licencia' => now()->addYear(),
                'estado_conductor' => 'Activo'
            ],
            [
                'user_id' => 12,
                'licencia' => 'Clase C',
                'numero_licencia' => 'LIC1010',
                'vencimiento_licencia' => now()->addYears(2),
                'estado_conductor' => 'Activo'
            ],
        ];

        foreach ($drivers as $driver) {
            Driver::firstOrCreate(
                ['user_id' => $driver['user_id']],
                $driver
            );
        }
    }
}
