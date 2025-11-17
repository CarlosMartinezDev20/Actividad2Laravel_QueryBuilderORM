<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Crea la tabla 'usuarios' con los campos: id, nombre, correo, telefono
     */
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id(); // Primary Key
            $table->string('nombre', 100); // Nombre del usuario
            $table->string('correo', 100)->unique(); // Correo electrónico único
            $table->string('telefono', 20); // Teléfono del usuario
            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     * Elimina la tabla 'usuarios'
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
