<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

/**
 * Tercer tipo de usuario: CLIENTE (huésped que reserva en línea).
 *  - Agrega 'cliente' al enum de roles de la tabla users.
 *  - Agrega id_cliente en reservaciones para saber qué cuenta hizo la reserva
 *    (así el cliente ve "Mis reservaciones"). Es nullable: las reservas que
 *    hace recepción no tienen cliente asociado.
 */
return new class extends Migration
{
    public function up(): void
    {
        // 1) Ampliar el enum de roles (MySQL requiere ALTER directo)
        DB::statement("ALTER TABLE users MODIFY COLUMN rol ENUM('recepcionista','gerente','cliente') NOT NULL DEFAULT 'recepcionista'");

        // 2) Vincular reservación con la cuenta del cliente que la creó
        Schema::table('reservaciones', function (Blueprint $table) {
            $table->foreignId('id_cliente')->nullable()->after('id_usuario')
                  ->constrained('users', 'id')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('reservaciones', function (Blueprint $table) {
            $table->dropConstrainedForeignId('id_cliente');
        });
        DB::statement("ALTER TABLE users MODIFY COLUMN rol ENUM('recepcionista','gerente') NOT NULL DEFAULT 'recepcionista'");
    }
};
