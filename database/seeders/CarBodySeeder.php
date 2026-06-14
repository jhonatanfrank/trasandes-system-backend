<?php

namespace Database\Seeders;

use App\Models\CarBody;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CarBodySeeder extends Seeder
{
    public function run(): void
    {
        $carBodies = [
            ['placa' => 'CB0001', 'capacidad' => 15000, 'descripcion' => 'Caja cerrada', 'estado_carbody' => 'Activo'],
            ['placa' => 'CB0002', 'capacidad' => 20000, 'descripcion' => 'Plataforma', 'estado_carbody' => 'Activo'],
            ['placa' => 'CB0003', 'capacidad' => 18000, 'descripcion' => 'Refrigerada', 'estado_carbody' => 'Activo'],
            ['placa' => 'CB0004', 'capacidad' => 25000, 'descripcion' => 'Cisterna', 'estado_carbody' => 'Inactivo'],
            ['placa' => 'CB0005', 'capacidad' => 12000, 'descripcion' => 'Camabaja', 'estado_carbody' => 'Inactivo'],
            ['placa' => 'CB0006', 'capacidad' => 22000, 'descripcion' => 'Volteo', 'estado_carbody' => 'Inactivo'],
        ];

        foreach ($carBodies as $c) {
            CarBody::firstOrCreate(['placa' => $c['placa']], $c);
        }
    }
}
