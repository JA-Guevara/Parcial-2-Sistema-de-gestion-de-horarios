<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Grupo extends Model
{
    use HasFactory;

    /**
     * Nombre de la tabla (opcional, Laravel lo infiere)
     */
    protected $table = 'grupos';

    /**
     * Campos asignables masivamente
     */
    protected $fillable = [
        'materia_id',
        'nombre',
        'capacidad',
    ];

    /**
     * Casting automático
     */
    protected $casts = [
        'capacidad' => 'integer',
    ];

    /**
     * Relaciones
     */

    // Un grupo pertenece a una materia
    public function materia()
    {
        return $this->belongsTo(Materia::class, 'materia_id');
    }

    // Un grupo puede tener varios horarios (clases en distintos días)
    public function horarios()
    {
        return $this->hasMany(Horario::class, 'grupo_id');
    }

    // Un grupo puede tener varios docentes asignados (según tu diseño futuro)
    public function docentes()
    {
        return $this->belongsToMany(Docente::class, 'carga_horaria', 'grupo_id', 'docente_id')
                    ->withPivot('horas_asignadas')
                    ->withTimestamps();
    }

    /**
     * Scope para filtrar grupos de una materia específica
     */
    public function scopePorMateria($query, $materiaId)
    {
        return $query->where('materia_id', $materiaId);
    }
}
