<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservacion extends Model
{
    protected $table = 'reservaciones';
    protected $primaryKey = 'id_reservacion';

    protected $fillable = [
        'id_usuario',
        'id_cliente',
        'id_huesped',
        'id_habitacion',
        'fecha_entrada',
        'fecha_salida',
        'estado',
        'notas',
    ];

    // Devuelve las fechas como "2026-08-10" (sin la hora), que es como
    // las espera el frontend en los <input type="date">.
    protected $casts = [
        'fecha_entrada' => 'date:Y-m-d',
        'fecha_salida'  => 'date:Y-m-d',
    ];

public function usuario()
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id');
    }

    public function cliente()
    {
        return $this->belongsTo(User::class, 'id_cliente', 'id');
    }

    public function huesped()
    {
        return $this->belongsTo(Huesped::class, 'id_huesped', 'id_huesped');
    }

    public function habitacion()
    {
        return $this->belongsTo(Habitacion::class, 'id_habitacion', 'id_habitacion');
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class, 'id_reservacion', 'id_reservacion');
    }
}
