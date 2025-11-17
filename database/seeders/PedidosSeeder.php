<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PedidosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Inserta al menos 5 pedidos de prueba en la tabla 'pedidos'
     */
    public function run(): void
    {
        // Insertar pedidos de prueba para diferentes usuarios
        DB::table('pedidos')->insert([
            [
                'producto' => 'Laptop Dell',
                'cantidad' => 1,
                'total' => 850.00,
                'id_usuario' => 1, // Roberto
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'producto' => 'Mouse Inalámbrico',
                'cantidad' => 2,
                'total' => 45.50,
                'id_usuario' => 2, // María
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'producto' => 'Teclado Mecánico',
                'cantidad' => 1,
                'total' => 120.00,
                'id_usuario' => 2, // María
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'producto' => 'Monitor 24 pulgadas',
                'cantidad' => 2,
                'total' => 380.00,
                'id_usuario' => 3, // Carlos
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'producto' => 'Webcam HD',
                'cantidad' => 1,
                'total' => 75.00,
                'id_usuario' => 4, // Rosa
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'producto' => 'Auriculares Bluetooth',
                'cantidad' => 3,
                'total' => 180.00,
                'id_usuario' => 5, // Ricardo
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'producto' => 'Tablet Samsung',
                'cantidad' => 1,
                'total' => 299.99,
                'id_usuario' => 1, // Roberto
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'producto' => 'Cable HDMI',
                'cantidad' => 5,
                'total' => 25.00,
                'id_usuario' => 2, // María
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'producto' => 'SSD 500GB',
                'cantidad' => 1,
                'total' => 89.99,
                'id_usuario' => 5, // Ricardo
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'producto' => 'Router WiFi',
                'cantidad' => 1,
                'total' => 150.00,
                'id_usuario' => 3, // Carlos
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
