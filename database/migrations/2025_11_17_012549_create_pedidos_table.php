<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Crea la tabla 'pedidos' con los campos: id, producto, cantidad, total, id_usuario (FK)
     */
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id(); // Primary Key
            $table->string('producto', 100); // Nombre del producto
            $table->integer('cantidad'); // Cantidad del producto
            $table->decimal('total', 10, 2); // Total del pedido (con 2 decimales)
            
            // Foreign Key hacia la tabla usuarios
            $table->unsignedBigInteger('id_usuario');
            $table->foreign('id_usuario')
                  ->references('id')
                  ->on('usuarios')
                  ->onDelete('cascade'); // Si se elimina un usuario, se eliminan sus pedidos
            
            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     * Elimina la tabla 'pedidos'
     */
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
