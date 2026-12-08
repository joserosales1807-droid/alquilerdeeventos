<?php

namespace Database\Seeders;

use App\Models\Pago;
use App\Models\Reserva;
use Illuminate\Database\Seeder;

class PagoSeeder extends Seeder
{
    public function run(): void
    {
        if (Pago::count() > 0) {
            return;
        }

        $reservas = Reserva::where('estado', '!=', 'cancelada')->orderBy('id')->get();
        $metodos = ['Efectivo', 'Transferencia', 'Tarjeta', 'Depósito'];

        foreach ($reservas as $i => $reserva) {
            $total = (float) $reserva->total;

            if ($reserva->estado === 'finalizada') {
                // Finalizadas: pagadas completamente en dos pagos (50% + 50%)
                $partes = [round($total * 0.5, 2), round($total - round($total * 0.5, 2), 2)];
            } elseif ($reserva->estado === 'confirmada') {
                // Confirmadas: anticipo del 40%
                $partes = [round($total * 0.4, 2)];
            } else {
                // Pendientes: la primera sin pagos, las demás con un pequeño abono del 10%
                $partes = $i % 2 === 0 ? [] : [round($total * 0.1, 2)];
            }

            foreach ($partes as $n => $monto) {
                Pago::create([
                    'reserva_id' => $reserva->id,
                    'fecha_pago' => now()->parse($reserva->fecha_evento)->subDays(15 - ($n * 10))->toDateString(),
                    'monto' => $monto,
                    'metodo_pago' => $metodos[($i + $n) % count($metodos)],
                    'referencia' => 'REF-'.str_pad($reserva->id * 10 + $n, 5, '0', STR_PAD_LEFT),
                    'observacion' => $n === 0 ? 'Anticipo' : 'Pago final',
                ]);
            }
        }
    }
}