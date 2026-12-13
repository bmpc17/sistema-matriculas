<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('calificaciones', function (Blueprint $table) {
            $table->string('tipo_evaluacion', 20)->default('actividad')->after('area'); // 'actividad' | 'examen'
            $table->unsignedTinyInteger('peso')->default(1)->after('nota'); // ponderación o peso relativo
        });
    }

    public function down(): void
    {
        Schema::table('calificaciones', function (Blueprint $table) {
            $table->dropColumn(['tipo_evaluacion', 'peso']);
        });
    }
};