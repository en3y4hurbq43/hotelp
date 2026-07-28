<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    protected $table = 'pagos';
    protected $primaryKey = 'id_pago';

    protected $fillable = [
        'id_reservacion',
        'monto',
        'fecha',
    ];

    public function reservacion()
    {
        return $this->belongsTo(Reservacion::class, 'id_reservacion', 'id_reservacion');
    }
}
