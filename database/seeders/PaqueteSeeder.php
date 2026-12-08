<?php

namespace Database\Seeders;

use App\Models\Paquete;
use App\Models\Servicio;
use Illuminate\Database\Seeder;

class PaqueteSeeder extends Seeder
{
    public function run(): void
    {
        // nombre, descripción, precio, duración (horas), capacidad (personas), servicios incluidos
        $paquetes = [
            ['Paquete corporativo básico', 'Ideal para reuniones y capacitaciones de hasta 50 personas.', 15000, 4, 50,
                ['Coordinación de actividades', 'Servicios de iluminación']],
            ['Paquete de celebración premium', 'Decoración, iluminación y coordinación para tu fiesta.', 35000, 6, 150,
                ['Organización de celebraciones', 'Decoración de eventos', 'Servicios de iluminación']],
            ['Paquete de evento empresarial completo', 'Escenario, iluminación y coordinación para grandes eventos.', 60000, 10, 300,
                ['Organización de eventos corporativos', 'Montaje de escenarios', 'Servicios de iluminación', 'Coordinación de actividades']],
        ];

        foreach ($paquetes as [$nombre, $descripcion, $precio, $duracion, $capacidad, $servicios]) {
            $paquete = Paquete::updateOrCreate(['nombre' => $nombre], [
                'descripcion'        => $descripcion,
                'precio'             => $precio,
                'duracion'           => $duracion,
                'capacidad_personas' => $capacidad,
                'estado'             => 'activo',
            ]);
            $paquete->servicios()->sync(Servicio::whereIn('nombre', $servicios)->pluck('id'));
        }
    }
}