<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Configuracion;

class ConfiguracionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $configuracion = [
        ['clave' => 'anio_academico_activo', 'valor' => '2025'],
        ['clave' => 'fecha_inicio_curso',    'valor' => '2025-09-10'],
        ['clave' => 'fecha_fin_curso',       'valor' => '2026-06-20'],
    ];

    foreach ($configuracion as $config) {
        Configuracion::updateOrCreate(
            ['clave' => $config['clave']],
            $config
        );
    }
}
}
