<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('docentes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('correo')->unique();
            $table->string('ci')->unique();
            $table->string('profesion')->nullable();
            $table->integer('carga_horaria_total')->default(0);
            $table->boolean('estado')->default(true); //activo, inactivo
            $table->timestamps();
        });
        
        DB::table('docentes')->insert([
            [
                'nombre' => 'Administrador',
                'correo' => 'prueba@prueba.com', // Contraseña encriptada
                'ci' => '178452',
                'profesion' => 1, 
                'carga_horaria_total' => 0,
                'estado' => true,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('docentes');
    }
};
