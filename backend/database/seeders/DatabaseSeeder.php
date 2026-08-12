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
        // firstOrCreate evita duplicados si el seeder corre en cada despliegue.
        User::firstOrCreate(
            ['email' => 'gerente@laspalmas.com'],
            ['name' => 'Laura Mendoza', 'password' => 'gerente123', 'rol' => 'gerente']
        );

        User::firstOrCreate(
            ['email' => 'recepcion@laspalmas.com'],
            ['name' => 'Carlos Rivas', 'password' => 'recepcion123', 'rol' => 'recepcionista']
        );

        $tipos = [
            '101' => ['sencilla', 850],  '102' => ['sencilla', 850],
            '103' => ['doble', 1250],    '104' => ['doble', 1250],
            '201' => ['doble', 1350],    '202' => ['doble', 1350],
            '203' => ['suite', 2400],    '204' => ['suite', 2400],
            '301' => ['suite', 2900],    '302' => ['sencilla', 900],
        ];

        foreach ($tipos as $numero => [$tipo, $precio]) {
            Habitacion::firstOrCreate(
                ['numero' => $numero],
                ['tipo' => $tipo, 'precio' => $precio, 'estado' => 'disponible']
            );
        }

        $huespedes = [
            ['Ana Torres Gil', '5551234567', 'TOGA900312MDF'],
            ['Miguel Salas Ruiz', '5559876543', 'SARM880725HDF'],
            ['Patricia Nava Lopez', '5554567890', 'NALP920104MDF'],
        ];

        foreach ($huespedes as [$nombre, $tel, $ident]) {
            Huesped::firstOrCreate(
                ['identificacion' => $ident],
                ['nombre' => $nombre, 'telefono' => $tel]
            );
        }
    }
}
