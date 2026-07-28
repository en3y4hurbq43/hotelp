<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pago;
use App\Models\Reservacion;
use Illuminate\Http\Request;

class PagoController extends Controller
{
    // RF-12: registrar pago asociado a una reservación
    public function store(Request $request)
    {
        $datos = $request->validate([
            'id_reservacion' => 'required|exists:reservaciones,id_reservacion',
            'monto'          => 'required|numeric|min:0',
            'fecha'          => 'required|date',
        ]);

        return response()->json(Pago::create($datos), 201);
    }

    // RF-13: recibo interno (no fiscal) al finalizar la estancia
    public function recibo(Reservacion $reservacion)
    {
        $reservacion->load(['huesped', 'habitacion', 'pagos']);

        $noches = \Carbon\Carbon::parse($reservacion->fecha_entrada)
            ->diffInDays(\Carbon\Carbon::parse($reservacion->fecha_salida));

        $totalHabitacion = $noches * $reservacion->habitacion->precio;
        $totalPagado = $reservacion->pagos->sum('monto');

        return response()->json([
            'reservacion'      => $reservacion,
            'noches'           => $noches,
            'precio_noche'     => $reservacion->habitacion->precio,
            'total_habitacion' => $totalHabitacion,
            'total_pagado'     => $totalPagado,
            'saldo'            => $totalHabitacion - $totalPagado,
        ]);
    }
}
