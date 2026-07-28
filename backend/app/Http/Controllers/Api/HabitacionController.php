<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Habitacion;
use App\Models\Reservacion;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** PASO 9 - CRUD completo de HABITACIONES (entidad principal 1). */
class HabitacionController extends Controller
{
    public function index(Request $request)
    {
        $query = Habitacion::query();

        if ($estado = $request->query('estado')) {
            $query->where('estado', $estado);
        }
        if ($tipo = $request->query('tipo')) {
            $query->where('tipo', $tipo);
        }

        return $query->orderBy('numero')->get();
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'numero' => ['required', 'string', 'max:10', 'unique:habitaciones,numero'],
            'tipo'   => ['required', Rule::in(['sencilla', 'doble', 'suite'])],
            'precio' => ['required', 'numeric', 'min:1', 'max:99999'],
            'estado' => ['nullable', Rule::in(['disponible', 'ocupada', 'mantenimiento'])],
        ], [
            'numero.required' => 'El numero de habitacion es obligatorio.',
            'numero.unique'   => 'Ya existe una habitacion con ese numero.',
            'precio.min'      => 'El precio debe ser mayor a cero.',
        ]);

        return response()->json(Habitacion::create($datos), 201);
    }

    public function show(Habitacion $habitacion)
    {
        return response()->json($habitacion);
    }

    public function update(Request $request, Habitacion $habitacion)
    {
        $datos = $request->validate([
            'numero' => ['required', 'string', 'max:10',
                Rule::unique('habitaciones', 'numero')->ignore($habitacion->id_habitacion, 'id_habitacion')],
            'tipo'   => ['required', Rule::in(['sencilla', 'doble', 'suite'])],
            'precio' => ['required', 'numeric', 'min:1', 'max:99999'],
            'estado' => ['required', Rule::in(['disponible', 'ocupada', 'mantenimiento'])],
        ]);

        $habitacion->update($datos);

        return response()->json($habitacion);
    }

    public function destroy(Habitacion $habitacion)
    {
        // Integridad referencial: no borrar si tiene historial de reservaciones.
        if ($habitacion->reservaciones()->exists()) {
            return response()->json([
                'message' => 'Esta habitacion tiene reservaciones y no se puede eliminar. Ponla en mantenimiento.',
            ], 422);
        }

        $habitacion->delete();

        return response()->json(['message' => 'Habitacion eliminada.']);
    }

    /**
     * GET /api/habitaciones/disponibles?entrada=2026-08-01&salida=2026-08-04
     * RF-06: consultar disponibilidad en un rango de fechas.
     */
    public function disponibles(Request $request)
    {
        $datos = $request->validate([
            'entrada' => ['required', 'date'],
            'salida'  => ['required', 'date', 'after:entrada'],
        ], [
            'salida.after' => 'La fecha de salida debe ser posterior a la de entrada.',
        ]);

        // Habitaciones con una reservacion viva que se traslapa con el rango.
        // Regla de traslape: existente.entrada < nueva.salida  Y  existente.salida > nueva.entrada
        $ocupadas = Reservacion::whereIn('estado', ['reservada', 'ocupada'])
            ->where('fecha_entrada', '<', $datos['salida'])
            ->where('fecha_salida', '>', $datos['entrada'])
            ->pluck('id_habitacion');

        return Habitacion::where('estado', '!=', 'mantenimiento')
            ->whereNotIn('id_habitacion', $ocupadas)
            ->orderBy('numero')
            ->get();
    }
}
