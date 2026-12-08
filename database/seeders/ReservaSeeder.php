<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Paquete;
use App\Models\Reserva;
use Illuminate\Database\Seeder;

class ReservaSeeder extends Seeder
{
    public function run(): void
    {
        if (Reserva::count() > 0) {
            return;
        }

        $clientes = Cliente::orderBy('id')->get();
        $paquetes = Paquete::orderBy('id')->get();

        // [cliente, paquete, días desde hoy, inicio, fin, lugar, invitados, estado]
        $datos = [
            [0, 0, -75, '14:00', '18:00', 'Hotel Plaza, Tegucigalpa', 40, 'finalizada'],
            [1, 1, -45, '18:00', '23:00', 'Salón Los Pinos, San Pedro Sula', 120, 'finalizada'],
            [2, 2, -20, '09:00', '19:00', 'Centro de Convenciones, Comayagüela', 300, 'finalizada'],
            [3, 0, 10, '15:00', '19:00', 'Oficinas Centrales, Tegucigalpa', 35, 'confirmada'],
            [4, 1, 25, '19:00', '23:30', 'Finca La Esperanza, Valle de Ángeles', 90, 'confirmada'],
            [5, 2, 40, '08:00', '18:00', 'Hotel Clarion, Tegucigalpa', 250, 'pendiente'],
            [0, 1, 55, '17:00', '22:00', 'Casa Club, Tegucigalpa', 60, 'pendiente'],
            [1, 0, 5, '10:00', '14:00', 'Auditorio Universitario', 80, 'cancelada'],
        ];

        foreach ($datos as [$c, $p, $dias, $inicio, $fin, $lugar, $invitados, $estado]) {
            $paquete = $paquetes[$p % $paquetes->count()];

            Reserva::create([
                'cliente_id' => $clientes[$c % $clientes->count()]->id,
                'paquete_id' => $paquete->id,
                'fecha_evento' => now()->addDays($dias)->toDateString(),
                'hora_inicio' => $inicio,
                'hora_finalizacion' => $fin,
                'lugar_evento' => $lugar,
                'cantidad_invitados' => $invitados,
                'total' => $paquete->precio,
                'estado' => $estado,
            ]);
        }
    }
}