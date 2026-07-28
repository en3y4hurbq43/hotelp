<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * PASO 9 - CRUD completo de USUARIOS.
 * Todas las rutas de este controlador estan detras de 'rol:gerente'.
 */
class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($buscar = $request->query('buscar')) {
            $query->where(function ($q) use ($buscar) {
                $q->where('name', 'like', "%$buscar%")
                  ->orWhere('email', 'like', "%$buscar%");
            });
        }

        return $query->orderBy('name')->get(['id', 'name', 'email', 'rol', 'created_at']);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'name'     => ['required', 'string', 'min:3', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            // Contrasena minima de 8 con letras y numeros (PASO 9: validaciones)
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'rol'      => ['required', Rule::in(['recepcionista', 'gerente'])],
        ], [
            'name.required'      => 'El nombre es obligatorio.',
            'name.min'           => 'El nombre debe tener al menos 3 caracteres.',
            'email.unique'       => 'Ese correo ya esta registrado.',
            'password.confirmed' => 'Las contrasenas no coinciden.',
        ]);

        // El cast 'hashed' del modelo aplica bcrypt automaticamente.
        $usuario = User::create($datos);

        return response()->json($usuario, 201);
    }

    public function show(User $usuario)
    {
        return response()->json($usuario);
    }

    public function update(Request $request, User $usuario)
    {
        $datos = $request->validate([
            'name'     => ['required', 'string', 'min:3', 'max:255'],
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($usuario->id)],
            // Al editar, la contrasena es opcional: solo se cambia si la escriben.
            'password' => ['nullable', 'confirmed', Password::min(8)->letters()->numbers()],
            'rol'      => ['required', Rule::in(['recepcionista', 'gerente'])],
        ]);

        if (empty($datos['password'])) {
            unset($datos['password']);
        }

        $usuario->update($datos);

        return response()->json($usuario);
    }

    public function destroy(Request $request, User $usuario)
    {
        // Un gerente no puede borrarse a si mismo y dejar el sistema sin acceso.
        if ($request->user()->id === $usuario->id) {
            return response()->json([
                'message' => 'No puedes eliminar tu propia cuenta.',
            ], 422);
        }

        if ($usuario->reservaciones()->exists()) {
            return response()->json([
                'message' => 'Este usuario tiene reservaciones registradas y no se puede eliminar.',
            ], 422);
        }

        $usuario->delete();

        return response()->json(['message' => 'Usuario eliminado.']);
    }
}
