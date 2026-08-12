<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservacion;
use Illuminate\Http\Request;

/**
 * Acciones del CLIENTE sobre sus propias reservaciones.
 * Todas usan auth()->id(), así un cliente solo ve y toca lo suyo.
 */
class ClienteController extends Controller
{
    /** GET /api/mis-reservaciones */
    public function misReservaciones(Request $request)
    {
        return Reservacion::with(['habitacion', 'pagos'])
            ->where('id_cliente', $request->user()->id)
            ->orderByDesc('fecha_entrada')
            ->get();
    }

    /** PATCH /api/mis-reservaciones/{reservacion}/cancelar */
    public function cancelar(Request $request, Reservacion $reservacion)
    {
        // Seguridad: solo puede cancelar SU propia reservación.
        if ($reservacion->id_cliente !== $request->user()->id) {
            return response()->json(['message' => 'No puedes modificar esta reservación.'], 403);
        }

        if (in_array($reservacion->estado, ['finalizada', 'cancelada'], true)) {
            return response()->json(['message' => 'Esta reservación ya no se puede cancelar.'], 422);
        }

        // No permitir cancelar si ya inició (fecha de entrada pasada)
        if ($reservacion->fecha_entrada < now()->toDateString()) {
            return response()->json(['message' => 'No se puede cancelar una estancia que ya comenzó.'], 422);
        }

        $reservacion->update(['estado' => 'cancelada']);

        return response()->json(['message' => 'Reservación cancelada.', 'reservacion' => $reservacion]);
    }
}
