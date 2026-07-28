<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Huesped extends Model
{
    protected $table = 'huespedes';
    protected $primaryKey = 'id_huesped';

    protected $fillable = [
        'nombre',
        'telefono',
        'identificacion',
    ];

    public function reservaciones()
    {
        return $this->hasMany(Reservacion::class, 'id_huesped', 'id_huesped');
    }
}
