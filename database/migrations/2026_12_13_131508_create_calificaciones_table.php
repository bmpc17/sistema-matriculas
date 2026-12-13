<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calificaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('matricula_id')->constrained('matriculas')->cascadeOnDelete();
            $table->string('periodo', 30); // ej. Bimestre I, Bimestre II, Trimestre I
            $table->string('area', 100);   // ej. Matemática, Comunicación, Ciencia y Tecnología
            $table->decimal('nota', 5, 2); // ej. 0.00 a 20.00
            $table->string('observacion', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calificaciones');
    }
};