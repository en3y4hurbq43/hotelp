<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Huesped;
use Illuminate\Http\Request;

class HuespedController extends Controller
{
    // RF-03 / RF-04: registrar y consultar huéspedes
    public function index(Request $request)
    {
        $query = Huesped::query();

        // Búsqueda por nombre o teléfono (como el filtro del wireframe)
        if ($buscar = $request->query('buscar')) {
            $query->where('nombre', 'like', "%$buscar%")
                  ->orWhere('telefono', 'like', "%$buscar%");
        }

        return $query->orderBy('nombre')->get();
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre'         => 'required|string|max:255',
            'telefono'       => 'nullable|string|max:30',
            'identificacion' => 'nullable|string|max:60',
        ]);

        return response()->json(Huesped::create($datos), 201);
    }

    public function show(Huesped $huesped)
    {
        return $huesped;
    }

    public function update(Request $request, Huesped $huesped)
    {
        $datos = $request->validate([
            'nombre'         => 'required|string|max:255',
            'telefono'       => 'nullable|string|max:30',
            'identificacion' => 'nullable|string|max:60',
        ]);

        $huesped->update($datos);
        return $huesped;
    }

    public function destroy(Huesped $huesped)
    {
        $huesped->delete();
        return response()->json(['message' => 'Huésped eliminado']);
    }
}
