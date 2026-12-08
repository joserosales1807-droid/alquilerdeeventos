<?php

namespace Database\Seeders;

use App\Models\Cliente;
use Illuminate\Database\Seeder;

class ClienteSeeder extends Seeder
{
    public function run(): void
    {
        $clientes = [
            ['nombre' => 'Cliente de Prueba', 'identidad' => '0501-1990-00001', 'telefono' => '9999-0001', 'correo' => 'cliente@eventos.com', 'direccion' => 'Col. Las Palmas, San Pedro Sula', 'estado' => 'activo'],
            ['nombre' => 'María Fernanda López', 'identidad' => '0501-1988-00234', 'telefono' => '9988-1122', 'correo' => 'maria.lopez@correo.com', 'direccion' => 'Col. Las Mercedes, San Pedro Sula', 'estado' => 'activo'],
            ['nombre' => 'Carlos Eduardo Martínez', 'identidad' => '0501-1985-00567', 'telefono' => '9877-3344', 'correo' => 'carlos.martinez@correo.com', 'direccion' => 'Barrio Guamilito, San Pedro Sula', 'estado' => 'activo'],
            ['nombre' => 'Ana Sofía Rodríguez', 'identidad' => '0501-1992-00890', 'telefono' => '3322-5566', 'correo' => 'ana.rodriguez@correo.com', 'direccion' => 'Col. Trejo, San Pedro Sula', 'estado' => 'activo'],
            ['nombre' => 'Distribuidora El Éxito S.A.', 'identidad' => '0501-2005-00012', 'telefono' => '2550-7788', 'correo' => 'compras@elexito.com', 'direccion' => 'Blvd. del Norte, San Pedro Sula', 'estado' => 'activo'],
            ['nombre' => 'José Luis Hernández', 'identidad' => '0501-1980-00345', 'telefono' => '9455-7788', 'correo' => 'jose.hernandez@correo.com', 'direccion' => 'Barrio Suyapa, San Pedro Sula', 'estado' => 'inactivo'],
        ];

        foreach ($clientes as $cliente) {
            Cliente::updateOrCreate(['correo' => $cliente['correo']], $cliente);
        }
    }
}