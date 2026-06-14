<?php

namespace App\Models;

use App\Models;
use Illuminate\Database\Eloquent\Model;

class Soat extends Model
{
    protected $fillable = [
        'vehicle_id',
        'fecha_vencimiento',
        'dias_vencidos',
        'estado',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
}
