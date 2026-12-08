<?php

namespace Database\Seeders;

use App\Models\Servicio;
use Illuminate\Database\Seeder;

class ServicioSeeder extends Seeder
{
    public function run(): void
    {
        // nombre, descripción, precio base, duración (horas), capacidad (personas), qué incluye
        $servicios = [
            ['Organización de eventos corporativos', 'Conferencias, lanzamientos, capacitaciones y reuniones empresariales con coordinación completa.', 8000, 6, 200,
                "Planificación y cronograma del evento\nCoordinación de proveedores\nRegistro y recepción de invitados\nSoporte logístico durante todo el evento\nInforme final del evento"],
            ['Decoración de eventos', 'Ambientación y diseño de espacios acorde al estilo y la temática de tu evento.', 4500, 4, 150,
                "Diseño de ambientación según la temática\nArreglos florales y centros de mesa\nMantelería y cubre sillas\nMontaje y desmontaje de la decoración"],
            ['Montaje de escenarios', 'Tarimas, pantallas y estructuras seguras para presentaciones y shows.', 6000, 5, 300,
                "Tarima con estructura segura\nPantalla y proyección\nSonido básico para presentaciones\nPersonal técnico de montaje"],
            ['Servicios de iluminación', 'Equipos profesionales de luces para crear el ambiente ideal.', 3500, 4, 200,
                "Luces ambientales y arquitectónicas\nIluminación para escenario\nOperador de luces durante el evento\nInstalación y retiro de equipos"],
            ['Organización de celebraciones', 'Bodas, cumpleaños, quinceañeras y fiestas planificadas a tu medida.', 7000, 6, 150,
                "Planificación completa de la celebración\nPrograma de actividades y animación\nCoordinación de menú y banquete\nAtención personalizada al anfitrión"],
            ['Coordinación de actividades', 'Un equipo que supervisa cada detalle durante el día de tu evento.', 2500, 8, 250,
                "Coordinador general en sitio\nSupervisión de proveedores\nControl de horarios y programa\nAtención de imprevistos"],
        ];

        foreach ($servicios as [$nombre, $descripcion, $precio, $duracion, $capacidad, $incluye]) {
            Servicio::updateOrCreate(['nombre' => $nombre], [
                'descripcion'        => $descripcion,
                'incluye'            => $incluye,
                'precio_base'        => $precio,
                'duracion_estimada'  => $duracion,
                'capacidad_personas' => $capacidad,
                'estado'             => 'activo',
            ]);
        }
    }
}