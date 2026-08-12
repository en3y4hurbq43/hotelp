<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Habitacion;
use App\Models\Huesped;
use App\Models\Pago;
use App\Models\Reservacion;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Endpoints PÚBLICOS del sitio web del hotel (no requieren token).
 *  - Catálogo de habitaciones y días ocupados (para el calendario).
 *  - Registro de una reservación pagada desde el sitio (PayPal).
 */
class SitioController extends Controller
{
    /** GET /api/sitio/habitaciones — catálogo público. */
    public function habitaciones()
    {
        return Habitacion::orderBy('numero')
            ->get(['id_habitacion', 'numero', 'tipo', 'precio']);
    }

    /**
     * GET /api/sitio/habitaciones/{habitacion}/ocupadas
     * Rangos reservados de esa habitación, para pintar el calendario.
     */
    public function ocupadas(Habitacion $habitacion)
    {
        $rangos = Reservacion::where('id_habitacion', $habitacion->id_habitacion)
            ->whereIn('estado', ['reservada', 'ocupada'])
            ->where('fecha_salida', '>=', now()->toDateString())
            ->orderBy('fecha_entrada')
            ->get(['fecha_entrada', 'fecha_salida']);

        return response()->json([
            'id_habitacion' => $habitacion->id_habitacion,
            'numero'        => $habitacion->numero,
            'ocupadas'      => $rangos,
        ]);
    }

    /**
     * POST /api/sitio/reservar
     * Registra una reservación hecha desde el sitio tras el pago con PayPal.
     * Crea el huésped, la reservación (estado "reservada") y el pago.
     *
     * Nota de alcance: el pago se confirma en el navegador con PayPal Sandbox.
     * Para producción convendría verificar la orden contra la API de PayPal
     * con las credenciales del servidor; aquí se registra la referencia.
     */
    public function reservar(Request $request)
    {
        $datos = $request->validate([
            'numero'          => ['required', 'string', 'exists:habitaciones,numero'],
            'fecha_entrada'   => ['required', 'date', 'after_or_equal:today'],
            'fecha_salida'    => ['required', 'date', 'after:fecha_entrada'],
            'nombre'          => ['required', 'string', 'min:3', 'max:255'],
            'email'           => ['required', 'email', 'max:255'],
            'telefono'        => ['nullable', 'string', 'max:30'],
            'monto'           => ['required', 'numeric', 'min:0'],
            'paypal_order_id' => ['required', 'string', 'max:100'],
        ], [
            'numero.exists'         => 'La habitación seleccionada no existe.',
            'fecha_salida.after'    => 'La fecha de salida debe ser posterior a la de entrada.',
            'paypal_order_id.required' => 'Falta la confirmación del pago.',
        ]);

        $habitacion = Habitacion::where('numero', $datos['numero'])->firstOrFail();

        // Revalidar disponibilidad en el servidor (evita doble reserva)
        $choque = Reservacion::where('id_habitacion', $habitacion->id_habitacion)
            ->whereIn('estado', ['reservada', 'ocupada'])
            ->where('fecha_entrada', '<', $datos['fecha_salida'])
            ->where('fecha_salida', '>', $datos['fecha_entrada'])
            ->exists();

        if ($choque) {
            throw ValidationException::withMessages([
                'fecha_entrada' => ['Lo sentimos, esas fechas acaban de ocuparse. Elige otras.'],
            ]);
        }

        // Usuario que "registra" la reserva del sitio: uno dedicado si existe,
        // o el primer usuario del sistema como respaldo (no rompe la FK).
        $registrador = User::where('email', 'sitio@laspalmas.com')->first()
            ?? User::orderBy('id')->first();

        $reservacion = DB::transaction(function () use ($datos, $habitacion, $registrador) {
            $huesped = Huesped::create([
                'nombre'   => $datos['nombre'],
                'telefono' => $datos['telefono'] ?? null,
            ]);

            // Si quien reserva es un CLIENTE con sesión iniciada, se vincula
            // la reserva a su cuenta para que la vea en "Mis reservaciones".
            $cliente = auth('sanctum')->user();
            $idCliente = ($cliente && $cliente->rol === 'cliente') ? $cliente->id : null;

            $reservacion = Reservacion::create([
                'id_usuario'    => $registrador->id,
                'id_cliente'    => $idCliente,
                'id_huesped'    => $huesped->id_huesped,
                'id_habitacion' => $habitacion->id_habitacion,
                'fecha_entrada' => $datos['fecha_entrada'],
                'fecha_salida'  => $datos['fecha_salida'],
                'estado'        => 'reservada',
                'notas'         => "Reserva en línea · {$datos['email']} · PayPal: {$datos['paypal_order_id']}",
            ]);

            Pago::create([
                'id_reservacion' => $reservacion->id_reservacion,
                'monto'          => $datos['monto'],
                'fecha'          => now()->toDateString(),
            ]);

            return $reservacion;
        });

        return response()->json([
            'ok'             => true,
            'id_reservacion' => $reservacion->id_reservacion,
            'mensaje'        => 'Reservación registrada con éxito.',
        ], 201);
    }
}
