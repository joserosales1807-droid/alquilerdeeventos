<?php

namespace Database\Seeders;

use App\Models\Servicio;
use Illuminate\Database\Seeder;

class ServicioSeeder extends Seeder
{
    public function run(): void
    {
        $servicios = [
            ['Organización de eventos corporativos', 'Conferencias, lanzamientos, capacitaciones y reuniones empresariales con coordinación completa.', 8000, 6],
            ['Decoración de eventos', 'Ambientación y diseño de espacios acorde al estilo y la temática de tu evento.', 4500, 4],
            ['Montaje de escenarios', 'Tarimas, pantallas y estructuras seguras para presentaciones y shows.', 6000, 5],
            ['Servicios de iluminación', 'Equipos profesionales de luces para crear el ambiente ideal.', 3500, 4],
            ['Organización de celebraciones', 'Bodas, cumpleaños, quinceañeras y fiestas planificadas a tu medida.', 7000, 6],
            ['Coordinación de actividades', 'Un equipo que supervisa cada detalle durante el día de tu evento.', 2500, 8],
        ];

        foreach ($servicios as [$nombre, $descripcion, $precio, $duracion]) {
            Servicio::updateOrCreate(['nombre' => $nombre], [
                'descripcion' => $descripcion, 'precio_base' => $precio, 'duracion_estimada' => $duracion, 'estado' => 'activo',
            ]);
        }
    }
}