<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservaciones', function (Blueprint $table) {
            $table->id('id_reservacion');        // PK

            // Llaves foráneas (tal cual tu diagrama)
            $table->foreignId('id_usuario')->constrained('users', 'id');
            $table->foreignId('id_huesped')->constrained('huespedes', 'id_huesped');
            $table->foreignId('id_habitacion')->constrained('habitaciones', 'id_habitacion');

            $table->date('fecha_entrada');
            $table->date('fecha_salida');

            // Estado del ciclo de la reservación (para check-in / check-out / cancelar)
            $table->enum('estado', ['reservada', 'ocupada', 'finalizada', 'cancelada'])
                  ->default('reservada');

            $table->text('notas')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservaciones');
    }
};
