<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Habitacion extends Model
{
    protected $table = 'habitaciones';
    protected $primaryKey = 'id_habitacion';

    protected $fillable = [
        'numero',
        'tipo',
        'precio',
        'estado',
    ];

    public function reservaciones()
    {
        return $this->hasMany(Reservacion::class, 'id_habitacion', 'id_habitacion');
    }
}
