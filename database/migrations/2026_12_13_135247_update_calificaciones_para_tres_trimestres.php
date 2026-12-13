<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('calificaciones', function (Blueprint $table) {
            if (Schema::hasColumn('calificaciones', 'tipo_evaluacion')) {
                $table->dropColumn('tipo_evaluacion');
            }
            if (Schema::hasColumn('calificaciones', 'peso')) {
                $table->dropColumn('peso');
            }
            if (Schema::hasColumn('calificaciones', 'periodo')) {
                $table->dropColumn('periodo');
            }
            if (Schema::hasColumn('calificaciones', 'nota')) {
                $table->dropColumn('nota');
            }

            $table->string('competencia', 150)->after('area');
            $table->decimal('trimestre_1', 5, 2)->nullable()->after('competencia');
            $table->decimal('trimestre_2', 5, 2)->nullable()->after('trimestre_1');
            $table->decimal('trimestre_3', 5, 2)->nullable()->after('trimestre_2');
        });
    }

    public function down(): void
    {
        Schema::table('calificaciones', function (Blueprint $table) {
            $table->dropColumn(['competencia', 'trimestre_1', 'trimestre_2', 'trimestre_3']);
            $table->string('periodo', 30)->nullable();
            $table->decimal('nota', 5, 2)->nullable();
        });
    }
};