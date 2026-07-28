<?php

namespace Database\Seeders;

use App\Models\Habitacion;
use App\Models\Huesped;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Usuarios de demostracion (para la exposicion, PASO 17)
        User::create([
            'name'     => 'Laura Mendoza',
            'email'    => 'gerente@laspalmas.com',
            'password' => 'gerente123',      // se encripta solo
            'rol'      => 'gerente',
        ]);

        User::create([
            'name'     => 'Carlos Rivas',
            'email'    => 'recepcion@laspalmas.com',
            'password' => 'recepcion123',
            'rol'      => 'recepcionista',
        ]);

        // Habitaciones: 3 pisos
        $tipos = [
            '101' => ['sencilla', 850],  '102' => ['sencilla', 850],
            '103' => ['doble', 1250],    '104' => ['doble', 1250],
            '201' => ['doble', 1350],    '202' => ['doble', 1350],
            '203' => ['suite', 2400],    '204' => ['suite', 2400],
            '301' => ['suite', 2900],    '302' => ['sencilla', 900],
        ];

        foreach ($tipos as $numero => [$tipo, $precio]) {
            Habitacion::create([
                'numero' => $numero,
                'tipo'   => $tipo,
                'precio' => $precio,
                'estado' => 'disponible',
            ]);
        }

        // Huespedes de ejemplo
        $huespedes = [
            ['Ana Torres Gil', '5551234567', 'TOGA900312MDF'],
            ['Miguel Salas Ruiz', '5559876543', 'SARM880725HDF'],
            ['Patricia Nava Lopez', '5554567890', 'NALP920104MDF'],
        ];

        foreach ($huespedes as [$nombre, $tel, $ident]) {
            Huesped::create([
                'nombre'         => $nombre,
                'telefono'       => $tel,
                'identificacion' => $ident,
            ]);
        }
    }
}
