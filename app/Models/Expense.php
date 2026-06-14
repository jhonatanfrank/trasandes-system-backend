<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    // Tabla asociada
    protected $table = 'expenses';

    // Atributos que se pueden asignar en masa
    protected $fillable = [
        'trip_id',
        'descripcion',
        'precio',
    ];

    /**
     * Relación: un gasto pertenece a un viaje
     */
    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }
}
