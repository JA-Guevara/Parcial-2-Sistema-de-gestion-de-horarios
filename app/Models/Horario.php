<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Horario extends Model
{
    use HasFactory;

    /**
     * Nombre de la tabla
     */
    protected $table = 'horarios';

    /**
     * Campos asignables masivamente
     */
    protected $fillable = [
        'grupo_id',
        'aula_id',
        'docente_id',
        'dia_semana',
        'hora_inicio',
        'hora_fin',
        'periodo_academico',
        'tipo_asignacion',
    ];

    /**
     * Casts automáticos
     */
    protected $casts = [
        'hora_inicio' => 'datetime:H:i',
        'hora_fin' => 'datetime:H:i',
    ];

    /**
     * Relaciones principales
     */

    // Un horario pertenece a un grupo
    public function grupo()
    {
        return $this->belongsTo(Grupo::class, 'grupo_id');
    }

    // Un horario pertenece a un aula
    public function aula()
    {
        return $this->belongsTo(Aula::class, 'aula_id');
    }

    // Un horario pertenece a un docente
    public function docente()
    {
        return $this->belongsTo(Docente::class, 'docente_id');
    }

    /**
     * Scopes (filtros reutilizables)
     */

    // Filtro por día de la semana
    public function scopeDia($query, $dia)
    {
        return $query->where('dia_semana', $dia);
    }

    // Filtro por periodo académico
    public function scopePeriodo($query, $periodo)
    {
        return $query->where('periodo_academico', $periodo);
    }

    // Filtro para buscar choques de horarios
    public function scopeConflictos($query, $dia, $inicio, $fin, $aulaId)
    {
        return $query->where('dia_semana', $dia)
            ->where('aula_id', $aulaId)
            ->where(function ($q) use ($inicio, $fin) {
                $q->whereBetween('hora_inicio', [$inicio, $fin])
                  ->orWhereBetween('hora_fin', [$inicio, $fin])
                  ->orWhere(function ($sub) use ($inicio, $fin) {
                      $sub->where('hora_inicio', '<=', $inicio)
                          ->where('hora_fin', '>=', $fin);
                  });
            });
    }

    /**
     * Método auxiliar para verificar si un horario se cruza con otro
     */
    public function seCruzaCon(Horario $otro): bool
    {
        return $this->dia_semana === $otro->dia_semana &&
               $this->aula_id === $otro->aula_id &&
               (
                   ($this->hora_inicio >= $otro->hora_inicio && $this->hora_inicio < $otro->hora_fin) ||
                   ($this->hora_fin > $otro->hora_inicio && $this->hora_fin <= $otro->hora_fin)
               );
    }
}
