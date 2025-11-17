<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsuariosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Inserta 5 usuarios de prueba en la tabla 'usuarios'
     */
    public function run(): void
    {
        // Insertar usuarios de prueba
        DB::table('usuarios')->insert([
            [
                'nombre' => 'Roberto Pérez',
                'correo' => 'roberto.perez@email.com',
                'telefono' => '555-0101',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'María García',
                'correo' => 'maria.garcia@email.com',
                'telefono' => '555-0102',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Carlos Martínez',
                'correo' => 'carlos.martinez@email.com',
                'telefono' => '555-0103',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Rosa López',
                'correo' => 'rosa.lopez@email.com',
                'telefono' => '555-0104',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Ricardo Fernández',
                'correo' => 'ricardo.fernandez@email.com',
                'telefono' => '555-0105',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
