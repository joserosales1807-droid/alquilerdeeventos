<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Paquete extends Model
{
    protected $fillable = ['nombre', 'descripcion', 'precio', 'duracion', 'capacidad_personas', 'estado'];

    public function servicios(): BelongsToMany
    {
        return $this->belongsToMany(Servicio::class, 'paquete_servicio')->withTimestamps();
    }

    public function reservas(): HasMany
    {
        return $this->hasMany(Reserva::class);
    }
}