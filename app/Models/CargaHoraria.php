<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CargaHoraria extends Model
{
    use HasFactory;

    /**
     * Nombre de la tabla
     */
    protected $table = 'carga_horaria';

    /**
     * Campos que se pueden asignar masivamente
     */
    protected $fillable = [
        'docente_id',
        'materia_id',
        'grupo_id',
        'horas_asignadas',
        'gestion',
    ];

    /**
     * Casting automático
     */
    protected $casts = [
        'horas_asignadas' => 'integer',
    ];

    /**
     * Relaciones
     */

    // Un registro pertenece a un docente
    public function docente()
    {
        return $this->belongsTo(Docente::class, 'docente_id');
    }

    // Un registro pertenece a una materia
    public function materia()
    {
        return $this->belongsTo(Materia::class, 'materia_id');
    }

    // Un registro pertenece a un grupo
    public function grupo()
    {
        return $this->belongsTo(Grupo::class, 'grupo_id');
    }

    /**
     * Scopes (consultas reutilizables)
     */

    // Filtrar por gestión académica (ej: 2025-1)
    public function scopeGestion($query, $gestion)
    {
        return $query->where('gestion', $gestion);
    }

    // Filtrar por docente
    public function scopePorDocente($query, $docenteId)
    {
        return $query->where('docente_id', $docenteId);
    }

    // Filtrar por materia
    public function scopePorMateria($query, $materiaId)
    {
        return $query->where('materia_id', $materiaId);
    }

    // Filtrar por grupo
    public function scopePorGrupo($query, $grupoId)
    {
        return $query->where('grupo_id', $grupoId);
    }

    /**
     * Obtener el total de horas asignadas a un docente en una gestión
     */
    public static function totalHorasPorDocente($docenteId, $gestion)
    {
        return self::where('docente_id', $docenteId)
            ->where('gestion', $gestion)
            ->sum('horas_asignadas');
    }
}
