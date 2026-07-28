<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * POST /api/login   (RF-02)
     * PASO 12 - Validacion de entradas + proteccion de contrasenas.
     */
    public function login(Request $request)
    {
        // 1) Validacion de entradas: si falla, Laravel responde 422 solo.
        $datos = $request->validate([
            'email'    => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'email.required'    => 'El correo es obligatorio.',
            'email.email'       => 'Escribe un correo valido.',
            'password.required' => 'La contrasena es obligatoria.',
        ]);

        $user = User::where('email', $datos['email'])->first();

        // 2) Hash::check compara contra el hash bcrypt. Nunca se compara
        //    texto plano ni se consulta la contrasena en el WHERE.
        if (!$user || !Hash::check($datos['password'], $user->password)) {
            // Mensaje generico a proposito: no revela si el correo existe.
            throw ValidationException::withMessages([
                'email' => ['Correo o contrasena incorrectos.'],
            ]);
        }

        // 3) Seguridad: invalida sesiones anteriores de este usuario para
        //    que solo haya un token activo a la vez (si roban uno viejo,
        //    ya no sirve tras un nuevo inicio de sesion).
        $user->tokens()->delete();

        return response()->json([
            'user'  => $user,
            'token' => $user->createToken('auth')->plainTextToken,
        ]);
    }

    /** POST /api/logout - revoca el token actual. */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Sesion cerrada.']);
    }

    /** GET /api/me - devuelve el usuario del token (lo usa Vue al recargar). */
    public function me(Request $request)
    {
        return response()->json($request->user());
    }
}
