<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservacion;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/** PASO 9 - CRUD completo de RESERVACIONES (entidad principal 2). */
class ReservacionController extends Controller
{
    public function index(Request $request)
    {
        $query = Reservacion::with(['huesped', 'habitacion', 'usuario:id,name']);

        if ($request->filled('desde')) {
            $query->where('fecha_salida', '>=', $request->query('desde'));
        }
        if ($request->filled('hasta')) {
            $query->where('fecha_entrada', '<=', $request->query('hasta'));
        }
        if ($request->filled('estado')) {
            $query->where('estado', $request->query('estado'));
        }

        return $query->orderByDesc('fecha_entrada')->get();
    }

    public function store(Request $request)
    {
        $datos = $request->validate($this->reglas(), $this->mensajes());

        $this->verificarDisponibilidad(
            $datos['id_habitacion'],
            $datos['fecha_entrada'],
            $datos['fecha_salida']
        );

        // Se toma del token, NO del body: el cliente no puede suplantar a otro usuario.
        $datos['id_usuario'] = $request->user()->id;
        $datos['estado'] = 'reservada';

        $reservacion = Reservacion::create($datos);

        return response()->json($reservacion->load(['huesped', 'habitacion']), 201);
    }

    public function show(Reservacion $reservacion)
    {
        return response()->json($reservacion->load(['huesped', 'habitacion', 'usuario:id,name', 'pagos']));
    }

    public function update(Request $request, Reservacion $reservacion)
    {
        if (in_array($reservacion->estado, ['finalizada', 'cancelada'], true)) {
            return response()->json([
                'message' => 'Una reservacion finalizada o cancelada ya no se puede modificar.',
            ], 422);
        }

        $datos = $request->validate($this->reglas(), $this->mensajes());

        // Se ignora a si misma para que no choque con su propio rango.
        $this->verificarDisponibilidad(
            $datos['id_habitacion'],
            $datos['fecha_entrada'],
            $datos['fecha_salida'],
            $reservacion->id_reservacion
        );

        $reservacion->update($datos);

        return response()->json($reservacion->load(['huesped', 'habitacion']));
    }

    public function destroy(Reservacion $reservacion)
    {
        if ($reservacion->pagos()->exists()) {
            return response()->json([
                'message' => 'Esta reservacion tiene pagos registrados. Cancelala en lugar de eliminarla.',
            ], 422);
        }

        $reservacion->delete();

        return response()->json(['message' => 'Reservacion eliminada.']);
    }

    /** RF-10: check-in. La habitacion pasa a ocupada. */
    public function checkin(Reservacion $reservacion)
    {
        if ($reservacion->estado !== 'reservada') {
            return response()->json(['message' => 'Solo se puede hacer check-in de una reservacion activa.'], 422);
        }

        $reservacion->update(['estado' => 'ocupada']);
        $reservacion->habitacion->update(['estado' => 'ocupada']);

        return response()->json($reservacion->load('habitacion'));
    }

    /** RF-11: check-out. La habitacion se libera. */
    public function checkout(Reservacion $reservacion)
    {
        if ($reservacion->estado !== 'ocupada') {
            return response()->json(['message' => 'Solo se puede hacer check-out de una habitacion ocupada.'], 422);
        }

        $reservacion->update(['estado' => 'finalizada']);
        $reservacion->habitacion->update(['estado' => 'disponible']);

        return response()->json($reservacion->load('habitacion'));
    }

    /** RF-09: cancelar. */
    public function cancelar(Reservacion $reservacion)
    {
        if ($reservacion->estado === 'finalizada') {
            return response()->json(['message' => 'Una estancia finalizada no se puede cancelar.'], 422);
        }

        $reservacion->update(['estado' => 'cancelada']);

        if ($reservacion->habitacion->estado === 'ocupada') {
            $reservacion->habitacion->update(['estado' => 'disponible']);
        }

        return response()->json($reservacion->load('habitacion'));
    }

    private function reglas(): array
    {
        return [
            'id_huesped'    => ['required', 'exists:huespedes,id_huesped'],
            'id_habitacion' => ['required', 'exists:habitaciones,id_habitacion'],
            'fecha_entrada' => ['required', 'date'],
            'fecha_salida'  => ['required', 'date', 'after:fecha_entrada'],
            'notas'         => ['nullable', 'string', 'max:500'],
        ];
    }

    private function mensajes(): array
    {
        return [
            'id_huesped.required'    => 'Selecciona un huesped.',
            'id_habitacion.required' => 'Selecciona una habitacion.',
            'fecha_entrada.required' => 'La fecha de entrada es obligatoria.',
            'fecha_salida.after'     => 'La fecha de salida debe ser posterior a la de entrada.',
        ];
    }

    /**
     * Regla de negocio central del sistema: impide el empalme de reservaciones.
     * Se valida en el servidor para que no dependa del frontend.
     */
    private function verificarDisponibilidad($idHabitacion, $entrada, $salida, $ignorarId = null): void
    {
        $choque = Reservacion::where('id_habitacion', $idHabitacion)
            ->whereIn('estado', ['reservada', 'ocupada'])
            ->where('fecha_entrada', '<', $salida)
            ->where('fecha_salida', '>', $entrada)
            ->when($ignorarId, fn ($q) => $q->where('id_reservacion', '!=', $ignorarId))
            ->exists();

        if ($choque) {
            throw ValidationException::withMessages([
                'id_habitacion' => ['Esa habitacion ya esta reservada en esas fechas.'],
            ]);
        }
    }
}
