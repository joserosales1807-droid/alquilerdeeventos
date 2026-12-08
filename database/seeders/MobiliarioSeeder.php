<?php

namespace Database\Seeders;

use App\Models\Mobiliario;
use Illuminate\Database\Seeder;

class MobiliarioSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['Mesa redonda para 8 personas', 'Mesas', 'Mesa redonda de madera con mantel', 40, 32, 120],
            ['Silla plegable blanca', 'Sillas', 'Silla plegable resistente', 300, 250, 15],
            ['Carpa 5x5 metros', 'Carpas', 'Carpa blanca con paredes laterales', 12, 8, 900],
            ['Tarima modular 2x1 m', 'Tarimas', 'Módulo de tarima con altura ajustable', 30, 24, 250],
            ['Bocina activa 15 pulgadas', 'Sonido', 'Bocina amplificada de 1000 W', 10, 7, 450],
            ['Proyector 5000 lúmenes', 'Proyección', 'Proyector con entradas HDMI y VGA', 6, 4, 700],
            ['Luz LED PAR RGB', 'Iluminación', 'Reflector LED de colores', 40, 36, 80],
        ];

        foreach ($items as [$nombre, $categoria, $descripcion, $total, $disponible, $precio]) {
            Mobiliario::updateOrCreate(['nombre' => $nombre], [
                'categoria' => $categoria, 'descripcion' => $descripcion, 'cantidad_total' => $total,
                'cantidad_disponible' => $disponible, 'precio_alquiler' => $precio, 'estado' => 'activo',
            ]);
        }
    }
}