<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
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

        return response()->json([
            'user'  => $user,
            'token' => $user->createToken('auth')->plainTextToken,
        ]);
    }

    /**
     * POST /api/auth/registro
     * Crea una cuenta de CLIENTE desde el sitio público y devuelve su token.
     */
    public function registro(Request $request)
    {
        $datos = $request->validate([
            'name'     => ['required', 'string', 'min:3', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'name.required'     => 'Escribe tu nombre.',
            'email.unique'      => 'Ese correo ya tiene una cuenta.',
            'password.confirmed'=> 'Las contraseñas no coinciden.',
        ]);

        $user = User::create([
            'name'     => $datos['name'],
            'email'    => $datos['email'],
            'password' => $datos['password'],   // el cast 'hashed' aplica bcrypt
            'rol'      => 'cliente',
        ]);

        return response()->json([
            'user'  => $user,
            'token' => $user->createToken('cliente')->plainTextToken,
        ], 201);
    }

    /**
     * POST /api/auth/recuperar
     * Recuperación de contraseña por correo, SOLO para clientes.
     * Si la cuenta es de personal (recepcionista/gerente), no envía correo:
     * avisa que esa contraseña la restablece el gerente.
     */
    public function recuperar(Request $request)
    {
        $datos = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $datos['email'])->first();

        if (!$user) {
            return response()->json([
                'tipo'    => 'noexiste',
                'message' => 'No encontramos una cuenta con ese correo.',
            ], 404);
        }

        // Regla pedida: el personal no recupera por correo.
        if (in_array($user->rol, ['recepcionista', 'gerente'], true)) {
            return response()->json([
                'tipo'    => 'empleado',
                'message' => 'Las contraseñas del personal las restablece el gerente desde el panel. Contáctalo para cambiarla.',
            ], 200);
        }

        // Cliente: genera token, lo guarda y envía el correo con el enlace.
        $token = Str::random(64);
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            ['token' => Hash::make($token), 'created_at' => now()]
        );

        $frontend = env('FRONTEND_URL', 'http://localhost:5173');
        $enlace = $frontend . '/#/restablecer?email=' . urlencode($user->email) . '&token=' . $token;

        Mail::raw(
            "Hola,\n\nRecibimos una solicitud para restablecer tu contraseña en Hotel Las Palmas.\n\n" .
            "Abre este enlace para crear una nueva contraseña (válido por 60 minutos):\n$enlace\n\n" .
            "Si no fuiste tú, ignora este correo.\n\nHotel Las Palmas",
            function ($m) use ($user) {
                $m->to($user->email)->subject('Restablece tu contraseña · Hotel Las Palmas');
            }
        );

        return response()->json([
            'tipo'    => 'cliente',
            'message' => 'Te enviamos un correo con instrucciones para restablecer tu contraseña.',
        ], 200);
    }

    /**
     * POST /api/auth/restablecer
     * Guarda la nueva contraseña del cliente usando el token del correo.
     */
    public function restablecer(Request $request)
    {
        $datos = $request->validate([
            'email'    => ['required', 'email'],
            'token'    => ['required', 'string'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $fila = DB::table('password_reset_tokens')->where('email', $datos['email'])->first();

        if (!$fila || !Hash::check($datos['token'], $fila->token)) {
            throw ValidationException::withMessages([
                'token' => ['El enlace no es válido. Solicita uno nuevo.'],
            ]);
        }

        // Vigencia: 60 minutos
        if (now()->diffInMinutes($fila->created_at) > 60) {
            throw ValidationException::withMessages([
                'token' => ['El enlace expiró. Solicita uno nuevo.'],
            ]);
        }

        $user = User::where('email', $datos['email'])->first();
        if (!$user || $user->rol !== 'cliente') {
            throw ValidationException::withMessages([
                'email' => ['No se puede restablecer esta cuenta por este medio.'],
            ]);
        }

        $user->update(['password' => $datos['password']]);   // el cast 'hashed' encripta
        DB::table('password_reset_tokens')->where('email', $datos['email'])->delete();

        return response()->json(['message' => 'Tu contraseña se actualizó. Ya puedes iniciar sesión.']);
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
