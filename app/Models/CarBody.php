<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CarBody extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'car_bodies';

    protected $fillable = [
        'placa',
        'capacidad',
        'estado_carbody',
        'descripcion',
        'imagen',
    ];

    /**
     * Un CarBody puede tener muchos viajes
     */
    public function trips()
    {
        return $this->hasMany(Trip::class, 'carroceria_id');
    }
}
