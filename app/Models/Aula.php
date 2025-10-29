<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Aula extends Model
{
    use HasFactory;

    /**
     * Nombre de la tabla (opcional si sigue la convención)
     */
    protected $table = 'aulas';

    /**
     * Campos asignables masivamente
     */
    protected $fillable = [
        'codigo',
        'nombre',
        'capacidad',
        'tipo',
        'ubicacion',
        'estado',
    ];

    /**
     * Casting automático de tipos de datos
     */
    protected $casts = [
        'estado' => 'boolean',
        'capacidad' => 'integer',
    ];

    /**
     * Relaciones
     * Un aula puede tener muchos horarios
     */
    public function horarios()
    {
        return $this->hasMany(Horario::class, 'aula_id');
    }

    /**
     * Scope para filtrar aulas disponibles
     */
    public function scopeDisponibles($query)
    {
        return $query->where('estado', true);
    }

    /**
     * Scope para buscar por tipo (física o virtual)
     */
    public function scopeTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }
}
