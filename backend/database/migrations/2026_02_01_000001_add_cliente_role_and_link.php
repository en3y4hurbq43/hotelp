<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tercer tipo de usuario: CLIENTE.
 * Como la columna 'rol' es string, 'cliente' es simplemente otro valor
 * permitido (compatible con MySQL y PostgreSQL, sin ALTER de ENUM).
 * Aquí solo se agrega id_cliente a reservaciones para "Mis reservaciones".
 */
return new class extends Migration
{
    public function up(): void
    {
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
    }
};
