<?php

namespace Database\Seeders;

use App\Models\CarBody;
use App\Models\Driver;
use App\Models\Trip;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TripSeeder extends Seeder
{
    public function run(): void
    {
        $drivers = Driver::all();
        $vehicles = Vehicle::all();
        $carBodies = CarBody::all();

        $estados = ['Pendiente', 'Pagado'];

        for ($i = 1; $i <= 20; $i++) {

            if ($i <= 13) {
                $estadoViaje = 'Finalizado';
            } elseif ($i <= 18) {
                $estadoViaje = 'EnRuta';
            } else {
                $estadoViaje = 'Retrasado';
            }

            Trip::create([
                'factura' => 'F000' . $i,
                'guia' => 'G000' . $i,
                'fecha_carga' => Carbon::now()->subDays(rand(1, 30))->toDateString(),
                'empresa' => 'Empresa ' . $i,
                'contacto' => 'Contacto ' . $i,
                'telefono' => '98765432' . $i,
                'ruc' => '20123456' . $i,
                'destino' => 'Destino ' . $i,
                'carga' => 'Carga ' . $i,
                'conductor_id' => $drivers->first()->id,
                'vehiculo_id' => $vehicles->first()->id,
                'carroceria_id' => $carBodies->first()->id,
                'detalles' => 'Detalles de la carga ' . $i,
                'permisos' => 'Permisos ' . $i,
                'fecha_estimada_entrega' => Carbon::now()->addDays(rand(1, 10))->toDateString(),
                'monto_cobrar' => rand(500, 5000),
                'estado_pago' => $estados[array_rand($estados)],
                'fecha_pago' => null,
                'estado_viaje' => $estadoViaje,
            ]);
        }
    }
}
