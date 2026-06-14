<?php

namespace Database\Seeders;

use App\Models\Vehicle;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    public function run(): void
    {
        $vehicles = [
            ['placa' => 'B4L986', 'tipo' => 'Camabaja', 'marca' => 'INTECPO Azul', 'modelo' => 'Standart', 'anio' => 2011, 'gps' => rand(0, 1), 'numero_ejes' => 3, 'capacidad_carga' => 32600, 'peso_seco' => 7400, 'estado_vehiculo' => 'Activo', 'observaciones' => null],
            ['placa' => 'ANF767', 'tipo' => 'Semi Trailer', 'marca' => 'KENWORTH Rojo', 'modelo' => 'T800', 'anio' => 2016, 'gps' => rand(0, 1), 'numero_ejes' => 3, 'capacidad_carga' => 19460, 'peso_seco' => 8027, 'estado_vehiculo' => 'Activo', 'observaciones' => null],
            ['placa' => 'D4Z792', 'tipo' => 'Camión Rebatible', 'marca' => 'HINO Blanco - Azul', 'modelo' => 'FG', 'anio' => 2012, 'gps' => rand(0, 1), 'numero_ejes' => 2, 'capacidad_carga' => 5500, 'peso_seco' => 10000, 'estado_vehiculo' => 'Activo', 'observaciones' => null],
            ['placa' => 'F4B987', 'tipo' => 'Camabaja', 'marca' => 'INTECPO Amarillo', 'modelo' => 'Standart', 'anio' => 2015, 'gps' => rand(0, 1), 'numero_ejes' => 4, 'capacidad_carga' => 39000, 'peso_seco' => 9000, 'estado_vehiculo' => 'Activo', 'observaciones' => null],
            ['placa' => 'Z1M983', 'tipo' => 'Plataforma', 'marca' => 'FACT Azul - Blanco', 'modelo' => 'Standart', 'anio' => 2003, 'gps' => rand(0, 1), 'numero_ejes' => 3, 'capacidad_carga' => 30030, 'peso_seco' => 6970, 'estado_vehiculo' => 'Inactivo', 'observaciones' => null],
            ['placa' => 'D3L988', 'tipo' => 'Camabaja', 'marca' => 'INTECPO Azul', 'modelo' => 'Standart', 'anio' => 2013, 'gps' => rand(0, 1), 'numero_ejes' => 2, 'capacidad_carga' => 25500, 'peso_seco' => 6500, 'estado_vehiculo' => 'Inactivo', 'observaciones' => null],
        ];

        foreach ($vehicles as $v) {
            Vehicle::firstOrCreate(['placa' => $v['placa']], $v);
        }
    }
}
