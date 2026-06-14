<?php

namespace App\Models;

use App\Models;
use Illuminate\Database\Eloquent\Model;

class Fine extends Model
{
    protected $fillable = [
        'vehicle_id',
        'descripcion',
        'pagada',
        'monto',
    ];

    protected $casts = [
        'pagada' => 'boolean',
        'monto' => 'decimal:2',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
}
