<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mobiliario extends Model
{
    protected $fillable = [
        'nombre', 'categoria', 'descripcion',
        'cantidad_total', 'cantidad_disponible', 'precio_alquiler', 'estado',
    ];
}