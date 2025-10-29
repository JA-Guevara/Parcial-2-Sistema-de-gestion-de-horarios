<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('horarios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grupo_id')->constrained('grupos');
            $table->foreignId('aula_id')->constrained('aulas');
            $table->foreignId('docente_id')->constrained('docentes');
            $table->string('dia_semana',20); //lunes, martes, miercoles, jueves, viernes
            $table->time('hora_inicio');
            $table->time('hora_fin');
            $table->string('periodo_academico',20); //2025-1, 2025-2
            $table->string('tipo_asignacion')->default('Manual'); //manual, automatico
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('horarios');
    }
};
