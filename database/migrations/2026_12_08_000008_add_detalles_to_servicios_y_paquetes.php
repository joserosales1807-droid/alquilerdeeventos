<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('servicios', function (Blueprint $table) {
            $table->text('incluye')->nullable()->after('descripcion');
            $table->unsignedInteger('capacidad_personas')->default(50)->after('duracion_estimada');
        });

        Schema::table('paquetes', function (Blueprint $table) {
            $table->unsignedInteger('capacidad_personas')->default(50)->after('duracion');
        });
    }

    public function down(): void
    {
        Schema::table('servicios', function (Blueprint $table) {
            $table->dropColumn(['incluye', 'capacidad_personas']);
        });

        Schema::table('paquetes', function (Blueprint $table) {
            $table->dropColumn('capacidad_personas');
        });
    }
};