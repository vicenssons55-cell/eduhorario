<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

use App\Models\User;
use App\Models\Nivel;
use App\Models\Curso;
use App\Models\Asignatura;
use App\Models\Aula;
use App\Models\FranjaHoraria;
use App\Models\FranjaCurso;
use App\Models\Matricula;
use App\Models\NivelAsignatura;
use App\Models\TramoHorario;

class PruebasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | NIVELES
        |--------------------------------------------------------------------------
        */

        $nivel1 = Nivel::updateOrCreate(
            ['nombre' => '1º ESO']
        );

        $nivel2 = Nivel::updateOrCreate(
            ['nombre' => '2º ESO']
        );

        /*
        |--------------------------------------------------------------------------
        | PROFESORES
        |--------------------------------------------------------------------------
        */

        $ana = User::updateOrCreate(
            ['email' => 'ana@eduhorario.com'],
            [
                'name' => 'Ana',
                'apellidos' => 'García',
                'password' => Hash::make('Profesor1234!'),
                'rol' => 'profesor',
                'jerarquia' => 1,
                'fecha_nacimiento' => '1985-05-10',
                'activo' => true,
            ]
        );

        $carlos = User::updateOrCreate(
            ['email' => 'carlos@eduhorario.com'],
            [
                'name' => 'Carlos',
                'apellidos' => 'López',
                'password' => Hash::make('Profesor1234!'),
                'rol' => 'profesor',
                'jerarquia' => 1,
                'fecha_nacimiento' => '1982-03-15',
                'activo' => true,
            ]
        );

        $maria = User::updateOrCreate(
            ['email' => 'maria@eduhorario.com'],
            [
                'name' => 'María',
                'apellidos' => 'Martínez',
                'password' => Hash::make('Profesor1234!'),
                'rol' => 'profesor',
                'jerarquia' => 1,
                'fecha_nacimiento' => '1987-09-21',
                'activo' => true,
            ]
        );

        $pedro = User::updateOrCreate(
            ['email' => 'pedro@eduhorario.com'],
            [
                'name' => 'Pedro',
                'apellidos' => 'Sánchez',
                'password' => Hash::make('Profesor1234!'),
                'rol' => 'profesor',
                'jerarquia' => 1,
                'fecha_nacimiento' => '1980-11-30',
                'activo' => true,
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | CURSOS
        |--------------------------------------------------------------------------
        */

        $curso1A = Curso::updateOrCreate(
            [
                'nivel_id' => $nivel1->id,
                'grupo' => 'A',
                'anio_academico' => 2024,
            ],
            [
                'tutor_id' => $ana->id,
            ]
        );

        $curso1B = Curso::updateOrCreate(
            [
                'nivel_id' => $nivel1->id,
                'grupo' => 'B',
                'anio_academico' => 2024,
            ],
            [
                'tutor_id' => $carlos->id,
            ]
        );

        $curso2A = Curso::updateOrCreate(
            [
                'nivel_id' => $nivel2->id,
                'grupo' => 'A',
                'anio_academico' => 2024,
            ],
            [
                'tutor_id' => $maria->id,
            ]
        );

        $curso2B = Curso::updateOrCreate(
            [
                'nivel_id' => $nivel2->id,
                'grupo' => 'B',
                'anio_academico' => 2024,
            ],
            [
                'tutor_id' => $pedro->id,
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | ASIGNATURAS
        |--------------------------------------------------------------------------
        */

        // 1º ESO obligatorias
        $mat1 = Asignatura::updateOrCreate(
            ['codigo' => 'MAT1'],
            ['nombre' => 'Matemáticas']
        );

        $len1 = Asignatura::updateOrCreate(
            ['codigo' => 'LEN1'],
            ['nombre' => 'Lengua']
        );

        $ing1 = Asignatura::updateOrCreate(
            ['codigo' => 'ING1'],
            ['nombre' => 'Inglés']
        );

        $cn1 = Asignatura::updateOrCreate(
            ['codigo' => 'CN1'],
            ['nombre' => 'Ciencias Naturales']
        );

        // 1º ESO optativas
        $mus1 = Asignatura::updateOrCreate(
            ['codigo' => 'MUS1'],
            ['nombre' => 'Música']
        );

        $pla1 = Asignatura::updateOrCreate(
            ['codigo' => 'PLA1'],
            ['nombre' => 'Plástica']
        );

        // 2º ESO obligatorias
        $mat2 = Asignatura::updateOrCreate(
            ['codigo' => 'MAT2'],
            ['nombre' => 'Matemáticas']
        );

        $len2 = Asignatura::updateOrCreate(
            ['codigo' => 'LEN2'],
            ['nombre' => 'Lengua']
        );

        $ing2 = Asignatura::updateOrCreate(
            ['codigo' => 'ING2'],
            ['nombre' => 'Inglés']
        );

        $his2 = Asignatura::updateOrCreate(
            ['codigo' => 'HIS2'],
            ['nombre' => 'Historia']
        );

        /*
        |--------------------------------------------------------------------------
        | RELACIÓN NIVEL-ASIGNATURA
        |--------------------------------------------------------------------------
        */

        // 1º ESO obligatorias
        foreach ([$mat1, $len1, $ing1, $cn1] as $asignatura) {
            NivelAsignatura::updateOrCreate(
                [
                    'nivel_id' => $nivel1->id,
                    'asignatura_id' => $asignatura->id,
                ],
                [
                    'tipo' => 'obligatoria',
                    'grupo_optativa' => null,
                ]
            );
        }

        // 1º ESO optativas
        foreach ([$mus1, $pla1] as $asignatura) {
            NivelAsignatura::updateOrCreate(
                [
                    'nivel_id' => $nivel1->id,
                    'asignatura_id' => $asignatura->id,
                ],
                [
                    'tipo' => 'optativa',
                    'grupo_optativa' => 1,
                ]
            );
        }

        // 2º ESO obligatorias
        foreach ([$mat2, $len2, $ing2, $his2] as $asignatura) {
            NivelAsignatura::updateOrCreate(
                [
                    'nivel_id' => $nivel2->id,
                    'asignatura_id' => $asignatura->id,
                ],
                [
                    'tipo' => 'obligatoria',
                    'grupo_optativa' => null,
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | AULAS
        |--------------------------------------------------------------------------
        */

        $aula1 = Aula::updateOrCreate(
            ['codigo' => 'A01'],
            [
                'nombre' => 'Aula 1',
                'tipo' => 'aula',
                'capacidad' => 30,
            ]
        );

        $aula2 = Aula::updateOrCreate(
            ['codigo' => 'A02'],
            [
                'nombre' => 'Aula 2',
                'tipo' => 'aula',
                'capacidad' => 30,
            ]
        );

        $laboratorio = Aula::updateOrCreate(
            ['codigo' => 'LAB1'],
            [
                'nombre' => 'Laboratorio',
                'tipo' => 'laboratorio',
                'capacidad' => 25,
            ]
        );

        $salaMusica = Aula::updateOrCreate(
            ['codigo' => 'MUS1'],
            [
                'nombre' => 'Sala de música',
                'tipo' => 'especial',
                'capacidad' => 20,
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | ALUMNOS
        |--------------------------------------------------------------------------
        */

        $alumnos1A = [
            ['Luis', 'Fernández', 'luis.fernandez1a@eduhorario.com'],
            ['Marta', 'Ruiz', 'marta.ruiz1a@eduhorario.com'],
            ['Pablo', 'Jiménez', 'pablo.jimenez1a@eduhorario.com'],
            ['Lucía', 'Navarro', 'lucia.navarro1a@eduhorario.com'],
            ['Sergio', 'Morales', 'sergio.morales1a@eduhorario.com'],
        ];

        $alumnos1B = [
            ['Carmen', 'Ortega', 'carmen.ortega1b@eduhorario.com'],
            ['Diego', 'Castro', 'diego.castro1b@eduhorario.com'],
            ['Elena', 'Romero', 'elena.romero1b@eduhorario.com'],
            ['Javier', 'Torres', 'javier.torres1b@eduhorario.com'],
            ['Paula', 'Vega', 'paula.vega1b@eduhorario.com'],
        ];

        $alumnos2A = [
            ['Raúl', 'Molina', 'raul.molina2a@eduhorario.com'],
            ['Andrea', 'Santos', 'andrea.santos2a@eduhorario.com'],
            ['Iván', 'Delgado', 'ivan.delgado2a@eduhorario.com'],
            ['Sara', 'Herrera', 'sara.herrera2a@eduhorario.com'],
            ['Álvaro', 'Prieto', 'alvaro.prieto2a@eduhorario.com'],
        ];

        $alumnos2B = [
            ['Noelia', 'Gil', 'noelia.gil2b@eduhorario.com'],
            ['Rubén', 'Fuentes', 'ruben.fuentes2b@eduhorario.com'],
            ['Cristina', 'Peña', 'cristina.pena2b@eduhorario.com'],
            ['Hugo', 'Reyes', 'hugo.reyes2b@eduhorario.com'],
            ['Natalia', 'Cruz', 'natalia.cruz2b@eduhorario.com'],
        ];

        // Crear alumnos 1º ESO A
        foreach ($alumnos1A as $datos) {
            $alumno = User::updateOrCreate(
                ['email' => $datos[2]],
                [
                    'name' => $datos[0],
                    'apellidos' => $datos[1],
                    'password' => Hash::make('Alumno1234!'),
                    'rol' => 'alumno',
                    'jerarquia' => 0,
                    'fecha_nacimiento' => '2011-01-01',
                    'activo' => true,
                ]
            );

            foreach ([$mat1, $len1, $ing1, $cn1, $mus1] as $asignatura) {
                Matricula::updateOrCreate(
                    [
                        'user_id' => $alumno->id,
                        'asignatura_id' => $asignatura->id,
                        'curso_id' => $curso1A->id,
                    ]
                );
            }
        }

        // Crear alumnos 1º ESO B
        foreach ($alumnos1B as $datos) {
            $alumno = User::updateOrCreate(
                ['email' => $datos[2]],
                [
                    'name' => $datos[0],
                    'apellidos' => $datos[1],
                    'password' => Hash::make('Alumno1234!'),
                    'rol' => 'alumno',
                    'jerarquia' => 0,
                    'fecha_nacimiento' => '2011-01-01',
                    'activo' => true,
                ]
            );

            foreach ([$mat1, $len1, $ing1, $cn1, $pla1] as $asignatura) {
                Matricula::updateOrCreate(
                    [
                        'user_id' => $alumno->id,
                        'asignatura_id' => $asignatura->id,
                        'curso_id' => $curso1B->id,
                    ]
                );
            }
        }

        // Crear alumnos 2º ESO A
        foreach ($alumnos2A as $datos) {
            $alumno = User::updateOrCreate(
                ['email' => $datos[2]],
                [
                    'name' => $datos[0],
                    'apellidos' => $datos[1],
                    'password' => Hash::make('Alumno1234!'),
                    'rol' => 'alumno',
                    'jerarquia' => 0,
                    'fecha_nacimiento' => '2010-01-01',
                    'activo' => true,
                ]
            );

            foreach ([$mat2, $len2, $ing2, $his2] as $asignatura) {
                Matricula::updateOrCreate(
                    [
                        'user_id' => $alumno->id,
                        'asignatura_id' => $asignatura->id,
                        'curso_id' => $curso2A->id,
                    ]
                );
            }
        }

        // Crear alumnos 2º ESO B
        foreach ($alumnos2B as $datos) {
            $alumno = User::updateOrCreate(
                ['email' => $datos[2]],
                [
                    'name' => $datos[0],
                    'apellidos' => $datos[1],
                    'password' => Hash::make('Alumno1234!'),
                    'rol' => 'alumno',
                    'jerarquia' => 0,
                    'fecha_nacimiento' => '2010-01-01',
                    'activo' => true,
                ]
            );

            foreach ([$mat2, $len2, $ing2, $his2] as $asignatura) {
                Matricula::updateOrCreate(
                    [
                        'user_id' => $alumno->id,
                        'asignatura_id' => $asignatura->id,
                        'curso_id' => $curso2B->id,
                    ]
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | TRAMOS HORARIOS EXISTENTES
        |--------------------------------------------------------------------------
        */

        $tramo1 = TramoHorario::where('orden', 1)->first();
        $tramo2 = TramoHorario::where('orden', 2)->first();

        /*
        |--------------------------------------------------------------------------
        | FRANJAS HORARIAS
        |--------------------------------------------------------------------------
        */

        // Lunes tramo 1 - Inglés compartido 1º ESO A y B
        $franjaIngles = FranjaHoraria::updateOrCreate(
            [
                'tramo_id' => $tramo1->id,
                'asignatura_id' => $ing1->id,
                'dia_semana' => 1,
            ],
            [
                'teacher_id' => $ana->id,
                'aula_id' => $aula1->id,
            ]
        );

        FranjaCurso::updateOrCreate([
            'franja_id' => $franjaIngles->id,
            'curso_id' => $curso1A->id,
        ]);

        FranjaCurso::updateOrCreate([
            'franja_id' => $franjaIngles->id,
            'curso_id' => $curso1B->id,
        ]);

        // Lunes tramo 2 - Matemáticas 1º ESO A
        $franjaMat = FranjaHoraria::updateOrCreate(
            [
                'tramo_id' => $tramo2->id,
                'asignatura_id' => $mat1->id,
                'dia_semana' => 1,
            ],
            [
                'teacher_id' => $ana->id,
                'aula_id' => $aula1->id,
            ]
        );

        FranjaCurso::updateOrCreate([
            'franja_id' => $franjaMat->id,
            'curso_id' => $curso1A->id,
        ]);

        // Martes tramo 1 - Lengua 1º ESO A
        $franjaLen = FranjaHoraria::updateOrCreate(
            [
                'tramo_id' => $tramo1->id,
                'asignatura_id' => $len1->id,
                'dia_semana' => 2,
            ],
            [
                'teacher_id' => $ana->id,
                'aula_id' => $aula1->id,
            ]
        );

        FranjaCurso::updateOrCreate([
            'franja_id' => $franjaLen->id,
            'curso_id' => $curso1A->id,
        ]);

        // Miércoles tramo 1 - Ciencias Naturales
        $franjaCN = FranjaHoraria::updateOrCreate(
            [
                'tramo_id' => $tramo1->id,
                'asignatura_id' => $cn1->id,
                'dia_semana' => 3,
            ],
            [
                'teacher_id' => $ana->id,
                'aula_id' => $laboratorio->id,
            ]
        );

        FranjaCurso::updateOrCreate([
            'franja_id' => $franjaCN->id,
            'curso_id' => $curso1A->id,
        ]);

        // Jueves tramo 1 - Música
        $franjaMusica = FranjaHoraria::updateOrCreate(
            [
                'tramo_id' => $tramo1->id,
                'asignatura_id' => $mus1->id,
                'dia_semana' => 4,
            ],
            [
                'teacher_id' => $ana->id,
                'aula_id' => $salaMusica->id,
            ]
        );

        FranjaCurso::updateOrCreate([
            'franja_id' => $franjaMusica->id,
            'curso_id' => $curso1A->id,
        ]);

        // 2º ESO A - Lunes tramo 1 Matemáticas
        $franja2Mat = FranjaHoraria::updateOrCreate(
            [
                'tramo_id' => $tramo1->id,
                'asignatura_id' => $mat2->id,
                'dia_semana' => 1,
            ],
            [
                'teacher_id' => $maria->id,
                'aula_id' => $aula2->id,
            ]
        );

        FranjaCurso::updateOrCreate([
            'franja_id' => $franja2Mat->id,
            'curso_id' => $curso2A->id,
        ]);

        // 2º ESO A - Martes tramo 1 Historia
        $franjaHistoria = FranjaHoraria::updateOrCreate(
            [
                'tramo_id' => $tramo1->id,
                'asignatura_id' => $his2->id,
                'dia_semana' => 2,
            ],
            [
                'teacher_id' => $maria->id,
                'aula_id' => $aula2->id,
            ]
        );

        FranjaCurso::updateOrCreate([
            'franja_id' => $franjaHistoria->id,
            'curso_id' => $curso2A->id,
        ]);
    }
}