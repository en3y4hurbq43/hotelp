<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\HabitacionController;
use App\Http\Controllers\Api\HuespedController;
use App\Http\Controllers\Api\PagoController;
use App\Http\Controllers\Api\ReporteController;
use App\Http\Controllers\Api\ReservacionController;
use App\Http\Controllers\Api\SitioController;
use App\Http\Controllers\Api\UsuarioController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API REST - Hotel Las Palmas   (PASO 11: Web Services)
|--------------------------------------------------------------------------
| Tres tipos de usuario: recepcionista, gerente y cliente.
| - Personal (recepcionista/gerente): módulos internos del panel.
| - Cliente: registro, login y sus propias reservaciones.
*/

// ---------- PUBLICO (sin token) ----------
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/auth/registro', [AuthController::class, 'registro'])->middleware('throttle:5,1');
Route::post('/auth/recuperar', [AuthController::class, 'recuperar'])->middleware('throttle:5,1');
Route::post('/auth/restablecer', [AuthController::class, 'restablecer'])->middleware('throttle:5,1');

Route::get('/sitio/habitaciones', [SitioController::class, 'habitaciones']);
Route::get('/sitio/habitaciones/{habitacion}/ocupadas', [SitioController::class, 'ocupadas']);
Route::post('/sitio/reservar', [SitioController::class, 'reservar']);

// ---------- CUALQUIER USUARIO AUTENTICADO ----------
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // ---- Área del CLIENTE ----
    Route::get('/mis-reservaciones', [ClienteController::class, 'misReservaciones']);
    Route::patch('/mis-reservaciones/{reservacion}/cancelar', [ClienteController::class, 'cancelar']);
});

// ---------- SOLO PERSONAL (recepcionista o gerente) ----------
Route::middleware(['auth:sanctum', 'rol:recepcionista,gerente'])->group(function () {

    // ---- CRUD 1: USUARIOS (solo gerente) ----
    Route::middleware('rol:gerente')->group(function () {
        Route::get('/usuarios', [UsuarioController::class, 'index']);
        Route::post('/usuarios', [UsuarioController::class, 'store']);
        Route::get('/usuarios/{usuario}', [UsuarioController::class, 'show']);
        Route::put('/usuarios/{usuario}', [UsuarioController::class, 'update']);
        Route::delete('/usuarios/{usuario}', [UsuarioController::class, 'destroy']);
    });

    // ---- CRUD 2: HUESPEDES ----
    Route::get('/huespedes', [HuespedController::class, 'index']);
    Route::post('/huespedes', [HuespedController::class, 'store']);
    Route::get('/huespedes/{huesped}', [HuespedController::class, 'show']);
    Route::put('/huespedes/{huesped}', [HuespedController::class, 'update']);
    Route::delete('/huespedes/{huesped}', [HuespedController::class, 'destroy']);

    // ---- CRUD 3: HABITACIONES (crear/editar/borrar solo gerente) ----
    Route::get('/habitaciones', [HabitacionController::class, 'index']);
    Route::get('/habitaciones/disponibles', [HabitacionController::class, 'disponibles']);
    Route::get('/habitaciones/{habitacion}', [HabitacionController::class, 'show']);
    Route::middleware('rol:gerente')->group(function () {
        Route::post('/habitaciones', [HabitacionController::class, 'store']);
        Route::put('/habitaciones/{habitacion}', [HabitacionController::class, 'update']);
        Route::delete('/habitaciones/{habitacion}', [HabitacionController::class, 'destroy']);
    });

    // ---- CRUD 4: RESERVACIONES ----
    Route::get('/reservaciones', [ReservacionController::class, 'index']);
    Route::post('/reservaciones', [ReservacionController::class, 'store']);
    Route::get('/reservaciones/{reservacion}', [ReservacionController::class, 'show']);
    Route::put('/reservaciones/{reservacion}', [ReservacionController::class, 'update']);
    Route::delete('/reservaciones/{reservacion}', [ReservacionController::class, 'destroy']);
    Route::patch('/reservaciones/{reservacion}/checkin', [ReservacionController::class, 'checkin']);
    Route::patch('/reservaciones/{reservacion}/checkout', [ReservacionController::class, 'checkout']);
    Route::patch('/reservaciones/{reservacion}/cancelar', [ReservacionController::class, 'cancelar']);

    // ---- PAGOS ----
    Route::post('/pagos', [PagoController::class, 'store']);
    Route::get('/reservaciones/{reservacion}/recibo', [PagoController::class, 'recibo']);

    // ---- REPORTES (solo gerente) ----
    Route::middleware('rol:gerente')->group(function () {
        Route::get('/reportes/ocupacion', [ReporteController::class, 'ocupacion']);
        Route::get('/reportes/ingresos', [ReporteController::class, 'ingresos']);
    });
});
