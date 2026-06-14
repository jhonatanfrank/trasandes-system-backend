<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    use HasFactory;

    protected $table = 'trips';

    protected $fillable = [
        'factura',
        'guia',
        'fecha_carga',
        'empresa',
        'contacto',
        'telefono',
        'ruc',
        'destino',
        'carga',
        'conductor_id',
        'vehiculo_id',
        'carroceria_id',
        'detalles',
        'permisos',
        'fecha_estimada_entrega',
        'monto_cobrar',
        'estado_pago',
        'fecha_pago',
        'estado_viaje'
    ];

    /**
     * Relación con el conductor
     */
    public function driver()
    {
        return $this->belongsTo(Driver::class, 'conductor_id')->withTrashed();
    }

    /**
     * Relación con el vehículo
     */
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'vehiculo_id')->withTrashed();
    }

    /**
     * Relación con la carrocería
     */
    public function car_body()
    {
        return $this->belongsTo(CarBody::class, 'carroceria_id')->withTrashed();
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class, 'trip_id');
    }
}
