<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('calificaciones', function (Blueprint $table) {
            if (Schema::hasColumn('calificaciones', 'area')) {
                $table->dropColumn('area');
            }
            if (Schema::hasColumn('calificaciones', 'competencia')) {
                $table->dropColumn('competencia');
            }
            if (! Schema::hasColumn('calificaciones', 'trimestre_1')) {
                $table->decimal('trimestre_1', 5, 2)->nullable();
            }
            if (! Schema::hasColumn('calificaciones', 'trimestre_2')) {
                $table->decimal('trimestre_2', 5, 2)->nullable();
            }
            if (! Schema::hasColumn('calificaciones', 'trimestre_3')) {
                $table->decimal('trimestre_3', 5, 2)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('calificaciones', function (Blueprint $table) {
            $table->string('area', 100)->nullable();
            $table->string('competencia', 150)->nullable();
            $table->dropColumn(['trimestre_1', 'trimestre_2', 'trimestre_3']);
        });
    }
};