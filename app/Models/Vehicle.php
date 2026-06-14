<?php

namespace App\Models;

use App\Models\Fine;
use App\Models\Soat;
use App\Models\TechnicalInspection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehicle extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'vehicles';

    protected $fillable = [
        'placa',
        'tipo',
        'marca',
        'modelo',
        'anio',
        'gps',
        'numero_ejes',
        'capacidad_carga',
        'peso_seco',
        'estado_vehiculo',
        'observaciones',
    ];

    protected $casts = [
        'anio' => 'integer',
        'gps' => 'boolean',
        'numero_ejes' => 'integer',
        'capacidad_carga' => 'integer',
        'peso_seco' => 'integer',
    ];

    // 🔗 Relaciones
    public function soats()
    {
        return $this->hasMany(Soat::class);
    }

    public function fines()
    {
        return $this->hasMany(Fine::class);
    }
}
