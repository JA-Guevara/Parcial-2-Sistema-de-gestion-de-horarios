<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Docente extends Model
{
    use HasFactory;

    /**
     * Nombre de la tabla asociada (opcional si sigue convención plural)
     */
    protected $table = 'docentes';

    /**
     * Atributos asignables masivamente (para create/update)
     */
    protected $fillable = [
        'nombre',
        'correo',
        'ci',
        'profesion',
        'carga_horaria_total',
        'estado',
    ];

    /**
     * Tipos de datos para casting automático
     */
    protected $casts = [
        'estado' => 'boolean',
    ];

    /**
     * Relaciones con otras tablas
     * Ejemplo: un docente tiene muchas cargas horarias
     */
    public function cargasHorarias()
    {
        return $this->hasMany(CargaHoraria::class, 'docente_id');
    }

    /**
     * Scope para filtrar docentes activos
     */
    public function scopeActivos($query)
    {
        return $query->where('estado', true);
    }
}
