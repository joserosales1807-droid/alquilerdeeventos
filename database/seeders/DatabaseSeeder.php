<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UsuarioSeeder::class,
            ClienteSeeder::class,
            ServicioSeeder::class,
            MobiliarioSeeder::class,
            PaqueteSeeder::class,
            ReservaSeeder::class,
            PagoSeeder::class,
        ]);
    }
}