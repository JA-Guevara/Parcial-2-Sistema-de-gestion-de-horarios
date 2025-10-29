<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ===== Permisos base por módulo (ajústalos a gusto)
        $permisos = [
            // Docentes
            'docentes.ver',
            'docentes.crear',
            'docentes.editar',
            'docentes.eliminar',

            // Materias
            'materias.ver',
            'materias.crear',
            'materias.editar',
            'materias.eliminar',

            // Aulas
            'aulas.ver',
            'aulas.crear',
            'aulas.editar',
            'aulas.eliminar',

            // Grupos
            'grupos.ver',
            'grupos.crear',
            'grupos.editar',
            'grupos.eliminar',

            // Horarios
            'horarios.ver',
            'horarios.crear',
            'horarios.editar',
            'horarios.eliminar',

            // Asistencias
            'asistencias.ver',
            'asistencias.registrar',
            'asistencias.editar',
            'asistencias.eliminar',

            // Reportes
            'reportes.ver',
            'reportes.exportar',

            // Carga Horaria
            'carga_horaria.ver',
            'carga_horaria.asignar',
        ];

        foreach ($permisos as $p) {
            Permission::firstOrCreate(['name' => $p, 'guard_name' => 'web']);
        }

        // ===== Roles
        $admin       = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $coordinador = Role::firstOrCreate(['name' => 'coordinador', 'guard_name' => 'web']);
        $docente     = Role::firstOrCreate(['name' => 'docente', 'guard_name' => 'web']);

        // ===== Asignación de permisos por rol
        // Admin: todo
        $admin->syncPermissions(Permission::all());

        // Coordinador: gestión académica y reportes (sin eliminar críticos si quieres)
        $coordinador->syncPermissions([
            'docentes.ver','docentes.crear','docentes.editar',
            'materias.ver','materias.crear','materias.editar',
            'aulas.ver','aulas.crear','aulas.editar',
            'grupos.ver','grupos.crear','grupos.editar',
            'horarios.ver','horarios.crear','horarios.editar',
            'asistencias.ver','asistencias.editar',
            'reportes.ver','reportes.exportar',
            'carga_horaria.ver','carga_horaria.asignar',
        ]);

        // Docente: lo mínimo operativo
        $docente->syncPermissions([
            'horarios.ver',
            'asistencias.ver',
            'asistencias.registrar',
            'reportes.ver',
        ]);


    }
}
