<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Servicio extends Model
{
    protected $fillable = [
        'nombre', 'descripcion', 'incluye', 'precio_base',
        'duracion_estimada', 'capacidad_personas', 'estado',
    ];

    public function paquetes(): BelongsToMany
    {
        return $this->belongsToMany(Paquete::class, 'paquete_servicio')->withTimestamps();
    }

    public function reservas(): HasMany
    {
        return $this->hasMany(Reserva::class);
    }

    /** Convierte el texto de "incluye" (una línea = un elemento) en un arreglo. */
    public function incluyeLista(): array
    {
        $lineas = preg_split('/\r\n|\r|\n/', (string) $this->incluye);

        return array_values(array_filter(array_map('trim', $lineas)));
    }
}