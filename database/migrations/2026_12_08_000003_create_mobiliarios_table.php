<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mobiliarios', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 120);
            $table->string('categoria', 80);
            $table->text('descripcion')->nullable();
            $table->unsignedInteger('cantidad_total');
            $table->unsignedInteger('cantidad_disponible');
            $table->decimal('precio_alquiler', 10, 2);
            $table->string('estado', 20)->default('activo');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mobiliarios');
    }
};