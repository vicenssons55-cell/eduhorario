<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permiso;

class PermisoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permisos = [
        // Gestión de usuarios
        ['nombre' => 'crear_usuarios',              'rol_minimo' => 'profesor', 'nivel' => 2, 'descripcion' => 'Dar de alta alumnos y profesores'],
        ['nombre' => 'editar_usuarios',             'rol_minimo' => 'profesor', 'nivel' => 2, 'descripcion' => 'Modificar datos de cualquier usuario'],
        ['nombre' => 'eliminar_usuarios',           'rol_minimo' => 'profesor', 'nivel' => 3, 'descripcion' => 'Dar de baja usuarios'],
        ['nombre' => 'matricular_alumnos',          'rol_minimo' => 'profesor', 'nivel' => 2, 'descripcion' => 'Asignar asignaturas y grupos a alumnos'],
        ['nombre' => 'matricula_masiva',            'rol_minimo' => 'profesor', 'nivel' => 3, 'descripcion' => 'Matricular alumnos en bloque'],

        // Gestión académica
        ['nombre' => 'crear_cursos',                'rol_minimo' => 'profesor', 'nivel' => 3, 'descripcion' => 'Crear grupos y cursos'],
        ['nombre' => 'crear_asignaturas',           'rol_minimo' => 'profesor', 'nivel' => 3, 'descripcion' => 'Añadir asignaturas al sistema'],
        ['nombre' => 'crear_aulas',                 'rol_minimo' => 'profesor', 'nivel' => 3, 'descripcion' => 'Añadir aulas al sistema'],
        ['nombre' => 'asignar_horario_base',        'rol_minimo' => 'profesor', 'nivel' => 3, 'descripcion' => 'Crear y editar franjas horarias base'],

        // Gestión de horarios
        ['nombre' => 'modificar_horario_propio',    'rol_minimo' => 'profesor', 'nivel' => 1, 'descripcion' => 'Cambiar, cancelar o desplazar sus propias clases'],
        ['nombre' => 'modificar_horario_ajeno',     'rol_minimo' => 'profesor', 'nivel' => 3, 'descripcion' => 'Modificar clases de otros profesores'],
        ['nombre' => 'crear_eventos',               'rol_minimo' => 'profesor', 'nivel' => 2, 'descripcion' => 'Crear charlas, excursiones, actos, etc.'],

        // Gestión de permisos
        ['nombre' => 'conceder_permisos',           'rol_minimo' => 'profesor', 'nivel' => 4, 'descripcion' => 'Asignar permisos hasta su propio nivel jerárquico'],
        ['nombre' => 'revocar_permisos',            'rol_minimo' => 'profesor', 'nivel' => 4, 'descripcion' => 'Revocar permisos que uno mismo haya concedido'],
        ['nombre' => 'designar_delegado',           'rol_minimo' => 'profesor', 'nivel' => 2, 'descripcion' => 'Asignar delegado en su curso'],

        // Historial
        ['nombre' => 'ver_historial_horarios',      'rol_minimo' => 'profesor', 'nivel' => 2, 'descripcion' => 'Consultar horarios de semanas pasadas de otros'],
        ['nombre' => 'descargar_historial_horarios','rol_minimo' => 'profesor', 'nivel' => 2, 'descripcion' => 'Descargar historiales en PDF o Excel'],

        // Delegado
        ['nombre' => 'crear_anotaciones_publicas',  'rol_minimo' => 'alumno',   'nivel' => 1, 'descripcion' => 'Crear anotaciones visibles para todo el curso'],
    ];

        foreach ($permisos as $permiso) {
            Permiso::updateOrCreate(
                ['nombre' => $permiso['nombre']],
                $permiso
            );
        }
    }
}
