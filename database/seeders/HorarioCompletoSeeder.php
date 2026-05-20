<?php

namespace Database\Seeders;

use App\Models\FranjaHoraria;
use App\Models\FranjaCurso;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HorarioCompletoSeeder extends Seeder
{
    public function run(): void
    {
        // Limpiar tablas relacionadas
        DB::table('franja_curso')->delete();
        DB::table('modificaciones_horario')->delete();
        DB::table('franjas_horarias')->delete();

        // Profesores
        // 3 = Ana (tutora 1ºESO A)
        // 4 = Carlos (tutor 1ºESO B)
        // 5 = María (tutora 2ºESO A)
        // 6 = Pedro (tutor 2ºESO B)

        // Cursos
        // 1 = 1ºESO A, 2 = 1ºESO B, 3 = 2ºESO A, 4 = 2ºESO B

        // Asignaturas 1ºESO: MAT1=1, LEN1=2, ING1=3, CN1=4, MUS1=5, PLA1=6
        // Asignaturas 2ºESO: MAT2=7, LEN2=8, ING2=9, HIS2=10

        // Tramos: 1=8-9, 2=9-10, 3=10-11, 4=Recreo, 5=11:30-12:30, 6=12:30-13:30, 7=13:30-14:30

        $franjas = [
            // ── 1º ESO A (profesor Ana, id=3) ──────────────────────────
            // Lunes
            ['tramo_id' => 1, 'asignatura_id' => 1, 'teacher_id' => 3, 'aula_id' => 1, 'dia_semana' => 1, 'cursos' => [1]],
            ['tramo_id' => 2, 'asignatura_id' => 2, 'teacher_id' => 3, 'aula_id' => 1, 'dia_semana' => 1, 'cursos' => [1]],
            ['tramo_id' => 3, 'asignatura_id' => 3, 'teacher_id' => 3, 'aula_id' => 1, 'dia_semana' => 1, 'cursos' => [1, 2]], // Inglés compartido A y B
            ['tramo_id' => 5, 'asignatura_id' => 4, 'teacher_id' => 3, 'aula_id' => 3, 'dia_semana' => 1, 'cursos' => [1]],
            ['tramo_id' => 6, 'asignatura_id' => 5, 'teacher_id' => 3, 'aula_id' => 4, 'dia_semana' => 1, 'cursos' => [1]],
            // Martes
            ['tramo_id' => 1, 'asignatura_id' => 2, 'teacher_id' => 3, 'aula_id' => 1, 'dia_semana' => 2, 'cursos' => [1]],
            ['tramo_id' => 2, 'asignatura_id' => 1, 'teacher_id' => 3, 'aula_id' => 1, 'dia_semana' => 2, 'cursos' => [1]],
            ['tramo_id' => 3, 'asignatura_id' => 4, 'teacher_id' => 3, 'aula_id' => 3, 'dia_semana' => 2, 'cursos' => [1]],
            ['tramo_id' => 5, 'asignatura_id' => 3, 'teacher_id' => 3, 'aula_id' => 1, 'dia_semana' => 2, 'cursos' => [1]],
            ['tramo_id' => 6, 'asignatura_id' => 2, 'teacher_id' => 3, 'aula_id' => 1, 'dia_semana' => 2, 'cursos' => [1]],
            // Miércoles
            ['tramo_id' => 1, 'asignatura_id' => 3, 'teacher_id' => 3, 'aula_id' => 1, 'dia_semana' => 3, 'cursos' => [1]],
            ['tramo_id' => 2, 'asignatura_id' => 4, 'teacher_id' => 3, 'aula_id' => 3, 'dia_semana' => 3, 'cursos' => [1]],
            ['tramo_id' => 3, 'asignatura_id' => 1, 'teacher_id' => 3, 'aula_id' => 1, 'dia_semana' => 3, 'cursos' => [1]],
            ['tramo_id' => 5, 'asignatura_id' => 5, 'teacher_id' => 3, 'aula_id' => 4, 'dia_semana' => 3, 'cursos' => [1]],
            ['tramo_id' => 6, 'asignatura_id' => 1, 'teacher_id' => 3, 'aula_id' => 1, 'dia_semana' => 3, 'cursos' => [1]],
            // Jueves
            ['tramo_id' => 1, 'asignatura_id' => 4, 'teacher_id' => 3, 'aula_id' => 3, 'dia_semana' => 4, 'cursos' => [1]],
            ['tramo_id' => 2, 'asignatura_id' => 2, 'teacher_id' => 3, 'aula_id' => 1, 'dia_semana' => 4, 'cursos' => [1]],
            ['tramo_id' => 3, 'asignatura_id' => 1, 'teacher_id' => 3, 'aula_id' => 1, 'dia_semana' => 4, 'cursos' => [1]],
            ['tramo_id' => 5, 'asignatura_id' => 3, 'teacher_id' => 3, 'aula_id' => 1, 'dia_semana' => 4, 'cursos' => [1]],
            ['tramo_id' => 6, 'asignatura_id' => 4, 'teacher_id' => 3, 'aula_id' => 3, 'dia_semana' => 4, 'cursos' => [1]],
            // Viernes
            ['tramo_id' => 1, 'asignatura_id' => 1, 'teacher_id' => 3, 'aula_id' => 1, 'dia_semana' => 5, 'cursos' => [1]],
            ['tramo_id' => 2, 'asignatura_id' => 3, 'teacher_id' => 3, 'aula_id' => 1, 'dia_semana' => 5, 'cursos' => [1]],
            ['tramo_id' => 3, 'asignatura_id' => 2, 'teacher_id' => 3, 'aula_id' => 1, 'dia_semana' => 5, 'cursos' => [1]],
            ['tramo_id' => 5, 'asignatura_id' => 4, 'teacher_id' => 3, 'aula_id' => 3, 'dia_semana' => 5, 'cursos' => [1]],
            ['tramo_id' => 6, 'asignatura_id' => 5, 'teacher_id' => 3, 'aula_id' => 4, 'dia_semana' => 5, 'cursos' => [1]],

            // ── 1º ESO B (profesor Carlos, id=4) ───────────────────────
            // Lunes
            ['tramo_id' => 1, 'asignatura_id' => 1, 'teacher_id' => 4, 'aula_id' => 2, 'dia_semana' => 1, 'cursos' => [2]],
            ['tramo_id' => 2, 'asignatura_id' => 2, 'teacher_id' => 4, 'aula_id' => 2, 'dia_semana' => 1, 'cursos' => [2]],
            ['tramo_id' => 5, 'asignatura_id' => 4, 'teacher_id' => 4, 'aula_id' => 3, 'dia_semana' => 1, 'cursos' => [2]],
            ['tramo_id' => 6, 'asignatura_id' => 6, 'teacher_id' => 4, 'aula_id' => 2, 'dia_semana' => 1, 'cursos' => [2]],
            // Martes
            ['tramo_id' => 1, 'asignatura_id' => 2, 'teacher_id' => 4, 'aula_id' => 2, 'dia_semana' => 2, 'cursos' => [2]],
            ['tramo_id' => 2, 'asignatura_id' => 1, 'teacher_id' => 4, 'aula_id' => 2, 'dia_semana' => 2, 'cursos' => [2]],
            ['tramo_id' => 3, 'asignatura_id' => 3, 'teacher_id' => 4, 'aula_id' => 2, 'dia_semana' => 2, 'cursos' => [2]],
            ['tramo_id' => 5, 'asignatura_id' => 6, 'teacher_id' => 4, 'aula_id' => 2, 'dia_semana' => 2, 'cursos' => [2]],
            ['tramo_id' => 6, 'asignatura_id' => 4, 'teacher_id' => 4, 'aula_id' => 3, 'dia_semana' => 2, 'cursos' => [2]],
            // Miércoles
            ['tramo_id' => 1, 'asignatura_id' => 3, 'teacher_id' => 4, 'aula_id' => 2, 'dia_semana' => 3, 'cursos' => [2]],
            ['tramo_id' => 2, 'asignatura_id' => 1, 'teacher_id' => 4, 'aula_id' => 2, 'dia_semana' => 3, 'cursos' => [2]],
            ['tramo_id' => 3, 'asignatura_id' => 4, 'teacher_id' => 4, 'aula_id' => 3, 'dia_semana' => 3, 'cursos' => [2]],
            ['tramo_id' => 5, 'asignatura_id' => 2, 'teacher_id' => 4, 'aula_id' => 2, 'dia_semana' => 3, 'cursos' => [2]],
            ['tramo_id' => 6, 'asignatura_id' => 6, 'teacher_id' => 4, 'aula_id' => 2, 'dia_semana' => 3, 'cursos' => [2]],
            // Jueves
            ['tramo_id' => 1, 'asignatura_id' => 4, 'teacher_id' => 4, 'aula_id' => 3, 'dia_semana' => 4, 'cursos' => [2]],
            ['tramo_id' => 2, 'asignatura_id' => 3, 'teacher_id' => 4, 'aula_id' => 2, 'dia_semana' => 4, 'cursos' => [2]],
            ['tramo_id' => 3, 'asignatura_id' => 2, 'teacher_id' => 4, 'aula_id' => 2, 'dia_semana' => 4, 'cursos' => [2]],
            ['tramo_id' => 5, 'asignatura_id' => 1, 'teacher_id' => 4, 'aula_id' => 2, 'dia_semana' => 4, 'cursos' => [2]],
            ['tramo_id' => 6, 'asignatura_id' => 4, 'teacher_id' => 4, 'aula_id' => 3, 'dia_semana' => 4, 'cursos' => [2]],
            // Viernes
            ['tramo_id' => 1, 'asignatura_id' => 1, 'teacher_id' => 4, 'aula_id' => 2, 'dia_semana' => 5, 'cursos' => [2]],
            ['tramo_id' => 2, 'asignatura_id' => 4, 'teacher_id' => 4, 'aula_id' => 3, 'dia_semana' => 5, 'cursos' => [2]],
            ['tramo_id' => 3, 'asignatura_id' => 6, 'teacher_id' => 4, 'aula_id' => 2, 'dia_semana' => 5, 'cursos' => [2]],
            ['tramo_id' => 5, 'asignatura_id' => 2, 'teacher_id' => 4, 'aula_id' => 2, 'dia_semana' => 5, 'cursos' => [2]],
            ['tramo_id' => 6, 'asignatura_id' => 3, 'teacher_id' => 4, 'aula_id' => 2, 'dia_semana' => 5, 'cursos' => [2]],

            // ── 2º ESO A (profesor María, id=5) ────────────────────────
            // Lunes
            ['tramo_id' => 1, 'asignatura_id' => 7,  'teacher_id' => 5, 'aula_id' => 1, 'dia_semana' => 1, 'cursos' => [3]],
            ['tramo_id' => 2, 'asignatura_id' => 8,  'teacher_id' => 5, 'aula_id' => 1, 'dia_semana' => 1, 'cursos' => [3]],
            ['tramo_id' => 3, 'asignatura_id' => 9,  'teacher_id' => 5, 'aula_id' => 1, 'dia_semana' => 1, 'cursos' => [3]],
            ['tramo_id' => 5, 'asignatura_id' => 10, 'teacher_id' => 5, 'aula_id' => 1, 'dia_semana' => 1, 'cursos' => [3]],
            ['tramo_id' => 6, 'asignatura_id' => 7,  'teacher_id' => 5, 'aula_id' => 1, 'dia_semana' => 1, 'cursos' => [3]],
            // Martes
            ['tramo_id' => 1, 'asignatura_id' => 9,  'teacher_id' => 5, 'aula_id' => 1, 'dia_semana' => 2, 'cursos' => [3]],
            ['tramo_id' => 2, 'asignatura_id' => 10, 'teacher_id' => 5, 'aula_id' => 1, 'dia_semana' => 2, 'cursos' => [3]],
            ['tramo_id' => 3, 'asignatura_id' => 7,  'teacher_id' => 5, 'aula_id' => 1, 'dia_semana' => 2, 'cursos' => [3]],
            ['tramo_id' => 5, 'asignatura_id' => 8,  'teacher_id' => 5, 'aula_id' => 1, 'dia_semana' => 2, 'cursos' => [3]],
            ['tramo_id' => 6, 'asignatura_id' => 9,  'teacher_id' => 5, 'aula_id' => 1, 'dia_semana' => 2, 'cursos' => [3]],
            // Miércoles
            ['tramo_id' => 1, 'asignatura_id' => 8,  'teacher_id' => 5, 'aula_id' => 1, 'dia_semana' => 3, 'cursos' => [3]],
            ['tramo_id' => 2, 'asignatura_id' => 7,  'teacher_id' => 5, 'aula_id' => 1, 'dia_semana' => 3, 'cursos' => [3]],
            ['tramo_id' => 3, 'asignatura_id' => 10, 'teacher_id' => 5, 'aula_id' => 1, 'dia_semana' => 3, 'cursos' => [3]],
            ['tramo_id' => 5, 'asignatura_id' => 9,  'teacher_id' => 5, 'aula_id' => 1, 'dia_semana' => 3, 'cursos' => [3]],
            ['tramo_id' => 6, 'asignatura_id' => 8,  'teacher_id' => 5, 'aula_id' => 1, 'dia_semana' => 3, 'cursos' => [3]],
            // Jueves
            ['tramo_id' => 1, 'asignatura_id' => 10, 'teacher_id' => 5, 'aula_id' => 1, 'dia_semana' => 4, 'cursos' => [3]],
            ['tramo_id' => 2, 'asignatura_id' => 9,  'teacher_id' => 5, 'aula_id' => 1, 'dia_semana' => 4, 'cursos' => [3]],
            ['tramo_id' => 3, 'asignatura_id' => 8,  'teacher_id' => 5, 'aula_id' => 1, 'dia_semana' => 4, 'cursos' => [3]],
            ['tramo_id' => 5, 'asignatura_id' => 7,  'teacher_id' => 5, 'aula_id' => 1, 'dia_semana' => 4, 'cursos' => [3]],
            ['tramo_id' => 6, 'asignatura_id' => 10, 'teacher_id' => 5, 'aula_id' => 1, 'dia_semana' => 4, 'cursos' => [3]],
            // Viernes
            ['tramo_id' => 1, 'asignatura_id' => 7,  'teacher_id' => 5, 'aula_id' => 1, 'dia_semana' => 5, 'cursos' => [3]],
            ['tramo_id' => 2, 'asignatura_id' => 10, 'teacher_id' => 5, 'aula_id' => 1, 'dia_semana' => 5, 'cursos' => [3]],
            ['tramo_id' => 3, 'asignatura_id' => 9,  'teacher_id' => 5, 'aula_id' => 1, 'dia_semana' => 5, 'cursos' => [3]],
            ['tramo_id' => 5, 'asignatura_id' => 8,  'teacher_id' => 5, 'aula_id' => 1, 'dia_semana' => 5, 'cursos' => [3]],
            ['tramo_id' => 6, 'asignatura_id' => 7,  'teacher_id' => 5, 'aula_id' => 1, 'dia_semana' => 5, 'cursos' => [3]],

            // ── 2º ESO B (profesor Pedro, id=6) ────────────────────────
            // Lunes
            ['tramo_id' => 1, 'asignatura_id' => 7,  'teacher_id' => 6, 'aula_id' => 2, 'dia_semana' => 1, 'cursos' => [4]],
            ['tramo_id' => 2, 'asignatura_id' => 8,  'teacher_id' => 6, 'aula_id' => 2, 'dia_semana' => 1, 'cursos' => [4]],
            ['tramo_id' => 3, 'asignatura_id' => 9,  'teacher_id' => 6, 'aula_id' => 2, 'dia_semana' => 1, 'cursos' => [4]],
            ['tramo_id' => 5, 'asignatura_id' => 10, 'teacher_id' => 6, 'aula_id' => 2, 'dia_semana' => 1, 'cursos' => [4]],
            ['tramo_id' => 6, 'asignatura_id' => 7,  'teacher_id' => 6, 'aula_id' => 2, 'dia_semana' => 1, 'cursos' => [4]],
            // Martes
            ['tramo_id' => 1, 'asignatura_id' => 9,  'teacher_id' => 6, 'aula_id' => 2, 'dia_semana' => 2, 'cursos' => [4]],
            ['tramo_id' => 2, 'asignatura_id' => 10, 'teacher_id' => 6, 'aula_id' => 2, 'dia_semana' => 2, 'cursos' => [4]],
            ['tramo_id' => 3, 'asignatura_id' => 7,  'teacher_id' => 6, 'aula_id' => 2, 'dia_semana' => 2, 'cursos' => [4]],
            ['tramo_id' => 5, 'asignatura_id' => 8,  'teacher_id' => 6, 'aula_id' => 2, 'dia_semana' => 2, 'cursos' => [4]],
            ['tramo_id' => 6, 'asignatura_id' => 9,  'teacher_id' => 6, 'aula_id' => 2, 'dia_semana' => 2, 'cursos' => [4]],
            // Miércoles
            ['tramo_id' => 1, 'asignatura_id' => 8,  'teacher_id' => 6, 'aula_id' => 2, 'dia_semana' => 3, 'cursos' => [4]],
            ['tramo_id' => 2, 'asignatura_id' => 7,  'teacher_id' => 6, 'aula_id' => 2, 'dia_semana' => 3, 'cursos' => [4]],
            ['tramo_id' => 3, 'asignatura_id' => 10, 'teacher_id' => 6, 'aula_id' => 2, 'dia_semana' => 3, 'cursos' => [4]],
            ['tramo_id' => 5, 'asignatura_id' => 9,  'teacher_id' => 6, 'aula_id' => 2, 'dia_semana' => 3, 'cursos' => [4]],
            ['tramo_id' => 6, 'asignatura_id' => 8,  'teacher_id' => 6, 'aula_id' => 2, 'dia_semana' => 3, 'cursos' => [4]],
            // Jueves
            ['tramo_id' => 1, 'asignatura_id' => 10, 'teacher_id' => 6, 'aula_id' => 2, 'dia_semana' => 4, 'cursos' => [4]],
            ['tramo_id' => 2, 'asignatura_id' => 9,  'teacher_id' => 6, 'aula_id' => 2, 'dia_semana' => 4, 'cursos' => [4]],
            ['tramo_id' => 3, 'asignatura_id' => 8,  'teacher_id' => 6, 'aula_id' => 2, 'dia_semana' => 4, 'cursos' => [4]],
            ['tramo_id' => 5, 'asignatura_id' => 7,  'teacher_id' => 6, 'aula_id' => 2, 'dia_semana' => 4, 'cursos' => [4]],
            ['tramo_id' => 6, 'asignatura_id' => 10, 'teacher_id' => 6, 'aula_id' => 2, 'dia_semana' => 4, 'cursos' => [4]],
            // Viernes
            ['tramo_id' => 1, 'asignatura_id' => 7,  'teacher_id' => 6, 'aula_id' => 2, 'dia_semana' => 5, 'cursos' => [4]],
            ['tramo_id' => 2, 'asignatura_id' => 10, 'teacher_id' => 6, 'aula_id' => 2, 'dia_semana' => 5, 'cursos' => [4]],
            ['tramo_id' => 3, 'asignatura_id' => 9,  'teacher_id' => 6, 'aula_id' => 2, 'dia_semana' => 5, 'cursos' => [4]],
            ['tramo_id' => 5, 'asignatura_id' => 8,  'teacher_id' => 6, 'aula_id' => 2, 'dia_semana' => 5, 'cursos' => [4]],
            ['tramo_id' => 6, 'asignatura_id' => 7,  'teacher_id' => 6, 'aula_id' => 2, 'dia_semana' => 5, 'cursos' => [4]],
        ];

        foreach ($franjas as $datos) {
            $cursos = $datos['cursos'];
            unset($datos['cursos']);

            $franja = FranjaHoraria::create($datos);

            foreach ($cursos as $cursoId) {
                FranjaCurso::create([
                    'franja_id' => $franja->id,
                    'curso_id'  => $cursoId,
                ]);
            }
        }
    }
}