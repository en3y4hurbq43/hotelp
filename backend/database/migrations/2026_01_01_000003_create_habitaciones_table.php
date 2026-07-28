<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('habitaciones', function (Blueprint $table) {
            $table->id('id_habitacion');         // PK
            $table->string('numero')->unique();  // ej. "101", "201"
            $table->enum('tipo', ['sencilla', 'doble', 'suite']);
            $table->decimal('precio', 10, 2);
            $table->enum('estado', ['disponible', 'ocupada', 'mantenimiento'])
                  ->default('disponible');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('habitaciones');
    }
};
