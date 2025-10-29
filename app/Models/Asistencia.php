<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Asistencia extends Model
{
    use HasFactory;

    /**
     * Nombre de la tabla (opcional, Laravel lo infiere correctamente)
     */
    protected $table = 'asistencias';

    /**
     * Campos que se pueden insertar o actualizar
     */
    protected $fillable = [
        'docente_id',
        'horario_id',
        'fecha',
        'hora_registro',
        'metodo_registro',
        'estado',
        'observaciones',
    ];

    /**
     * Casting automático de tipos
     */
    protected $casts = [
        'fecha' => 'date',
        'hora_registro' => 'datetime:H:i',
    ];

    /**
     * Relaciones
     */

    // Una asistencia pertenece a un docente
    public function docente()
    {
        return $this->belongsTo(Docente::class, 'docente_id');
    }

    // Una asistencia pertenece a un horario específico
    public function horario()
    {
        return $this->belongsTo(Horario::class, 'horario_id');
    }

    /**
     * Scopes (filtros reutilizables)
     */

    // Filtrar asistencias por fecha
    public function scopePorFecha($query, $fecha)
    {
        return $query->where('fecha', $fecha);
    }

    // Filtrar asistencias de un docente
    public function scopePorDocente($query, $docenteId)
    {
        return $query->where('docente_id', $docenteId);
    }

    // Filtrar por estado (presente, ausente, tarde)
    public function scopePorEstado($query, $estado)
    {
        return $query->where('estado', $estado);
    }

    /**
     * Verificar si el docente registró asistencia en una fecha y horario específicos
     */
    public static function existeRegistro($docenteId, $horarioId, $fecha)
    {
        return self::where('docente_id', $docenteId)
            ->where('horario_id', $horarioId)
            ->where('fecha', $fecha)
            ->exists();
    }
}
