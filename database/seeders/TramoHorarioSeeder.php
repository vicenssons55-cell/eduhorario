<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TramoHorario;

class TramoHorarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $tramos = [
        ['orden' => 1, 'nombre' => '1ª hora',  'hora_inicio' => '08:00', 'hora_fin' => '09:00'],
        ['orden' => 2, 'nombre' => '2ª hora',  'hora_inicio' => '09:00', 'hora_fin' => '10:00'],
        ['orden' => 3, 'nombre' => '3ª hora',  'hora_inicio' => '10:00', 'hora_fin' => '11:00'],
        ['orden' => 4, 'nombre' => 'Recreo',   'hora_inicio' => '11:00', 'hora_fin' => '11:30'],
        ['orden' => 5, 'nombre' => '4ª hora',  'hora_inicio' => '11:30', 'hora_fin' => '12:30'],
        ['orden' => 6, 'nombre' => '5ª hora',  'hora_inicio' => '12:30', 'hora_fin' => '13:30'],
        ['orden' => 7, 'nombre' => '6ª hora',  'hora_inicio' => '13:30', 'hora_fin' => '14:30'],
    ];

    foreach ($tramos as $tramo) {
        TramoHorario::updateOrCreate(
            ['orden' => $tramo['orden']],
            $tramo
        );
    }
}
}
