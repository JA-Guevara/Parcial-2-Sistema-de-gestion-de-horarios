<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Materia extends Model
{
    use HasFactory;

    /**
     * Nombre de la tabla asociada (opcional si sigue convención)
     */
    protected $table = 'materias';

    /**
     * Campos asignables masivamente
     */
    protected $fillable = [
        'codigo',
        'nombre',
        'tipo',
        'semestre',
    ];

    /**
     * Relaciones
     * Una materia puede tener muchas cargas horarias y grupos
     */
    public function cargasHorarias()
    {
        return $this->hasMany(CargaHoraria::class, 'materia_id');
    }

    public function grupos()
    {
        return $this->hasMany(Grupo::class, 'materia_id');
    }

    /**
     * Scope para buscar por tipo (teórica, práctica, mixta)
     */
    public function scopeTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    /**
     * Scope para buscar por semestre
     */
    public function scopeSemestre($query, $semestre)
    {
        return $query->where('semestre', $semestre);
    }
}
