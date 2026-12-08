<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        $usuarios = [
            ['Administrador General', 'admin@eventos.com', 'admin12345', 'administrador'],
            ['Empleado de Eventos', 'empleado@eventos.com', 'empleado12345', 'empleado'],
            ['Cliente de Prueba', 'cliente@eventos.com', 'cliente12345', 'cliente'],
        ];

        foreach ($usuarios as [$nombre, $correo, $clave, $rol]) {
            User::updateOrCreate(['email' => $correo], [
                'name' => $nombre, 'password' => Hash::make($clave), 'rol' => $rol,
            ]);
        }
    }
}