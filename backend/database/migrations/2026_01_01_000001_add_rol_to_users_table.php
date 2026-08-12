<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Laravel ya trae la tabla "users" (id, name, email, password).
// La reutilizamos como tu tabla USUARIOS y solo le agregamos "rol".
// Mapeo con tu diagrama: id_usuario -> id, nombre -> name, correo -> email.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('rol')->default('recepcionista');  // valores: recepcionista | gerente | cliente
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('rol');
        });
    }
};
