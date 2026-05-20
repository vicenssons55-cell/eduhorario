<?php

namespace App\Livewire\Horario;

use App\Models\FranjaHoraria;
use App\Models\TramoHorario;
use Livewire\Component;

class HorarioBase extends Component
{
    public $franjaSeleccionada = null;

    public function seleccionarFranja(int $franjaId): void
    {
        $franja = FranjaHoraria::with(['tramo', 'asignatura', 'teacher', 'aula', 'cursos'])
            ->findOrFail($franjaId);

        $this->franjaSeleccionada = [
            'asignatura'  => $franja->asignatura->nombre,
            'aula'        => $franja->aula->nombre,
            'profesor'    => $franja->teacher->name . ' ' . $franja->teacher->apellidos,
            'cursos'      => $franja->cursos->pluck('grupo')->join(', '),
            'hora_inicio' => substr($franja->tramo->hora_inicio, 0, 5),
            'hora_fin'    => substr($franja->tramo->hora_fin, 0, 5),
            'dia'         => $this->nombreDia($franja->dia_semana),
        ];

        $this->dispatch('open-modal', name: 'detalle-franja-base');
    }

    private function nombreDia(int $dia): string
    {
        return match($dia) {
            1 => 'Lunes',
            2 => 'Martes',
            3 => 'Miércoles',
            4 => 'Jueves',
            5 => 'Viernes',
            default => 'Desconocido',
        };
    }

    public function render()
    {
        $user = auth()->user();
        $tramos = TramoHorario::orderBy('orden')->get();
        $dias = collect([1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves', 5 => 'Viernes']);

        if ($user->rol === 'alumno') {
            $cursoIds = $user->matriculas()->pluck('curso_id')->unique();
            $franjas = FranjaHoraria::with(['tramo', 'asignatura', 'teacher', 'aula', 'cursos.nivel'])
                ->whereHas('cursos', fn($q) => $q->whereIn('cursos.id', $cursoIds))
                ->get()
                ->groupBy('dia_semana');
        } else {
            $franjas = FranjaHoraria::with(['tramo', 'asignatura', 'cursos.nivel', 'aula'])
                ->where('teacher_id', $user->id)
                ->get()
                ->groupBy('dia_semana');
        }

        return view('livewire.horario.horario-base', [
            'tramos'  => $tramos,
            'dias'    => $dias,
            'franjas' => $franjas,
        ]);
    }
}