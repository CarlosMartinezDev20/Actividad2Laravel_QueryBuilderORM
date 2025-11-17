<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     * Llama a los seeders de usuarios y pedidos
     */
    public function run(): void
    {
        // Llamar a los seeders personalizados
        $this->call([
            UsuariosSeeder::class,
            PedidosSeeder::class,
        ]);
    }
}
