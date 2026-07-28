<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Habitacion;
use App\Models\Pago;
use App\Models\Reservacion;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    // RF-14: reporte de ocupación por rango de fechas
    public function ocupacion(Request $request)
    {
        $request->validate([
            'desde' => 'required|date',
            'hasta' => 'required|date|after_or_equal:desde',
        ]);

        $desde = $request->query('desde');
        $hasta = $request->query('hasta');

        $totalHabitaciones = Habitacion::count();

        // Reservaciones que se traslapan con el periodo consultado
        $ocupadas = Reservacion::whereIn('estado', ['reservada', 'ocupada', 'finalizada'])
            ->where('fecha_entrada', '<=', $hasta)
            ->where('fecha_salida', '>=', $desde)
            ->count();

        $porcentaje = $totalHabitaciones > 0
            ? round(($ocupadas / $totalHabitaciones) * 100, 1)
            : 0;

        return response()->json([
            'desde'              => $desde,
            'hasta'              => $hasta,
            'total_habitaciones' => $totalHabitaciones,
            'habitaciones_ocupadas' => $ocupadas,
            'porcentaje_ocupacion'  => $porcentaje,
        ]);
    }

    // RF-15: reporte de ingresos por rango de fechas
    public function ingresos(Request $request)
    {
        $request->validate([
            'desde' => 'required|date',
            'hasta' => 'required|date|after_or_equal:desde',
        ]);

        $total = Pago::whereBetween('fecha', [
            $request->query('desde'),
            $request->query('hasta'),
        ])->sum('monto');

        return response()->json([
            'desde'          => $request->query('desde'),
            'hasta'          => $request->query('hasta'),
            'total_ingresos' => $total,
        ]);
    }
}
