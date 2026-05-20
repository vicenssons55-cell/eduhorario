<?php

namespace App\Livewire\Horario;

use App\Models\FranjaHoraria;
use App\Models\TramoHorario;
use Illuminate\Support\Carbon;
use Livewire\Component;

class HorarioHoy extends Component
{
    public function render()
    {
        $user = auth()->user();
        $diaSemana = Carbon::now()->dayOfWeekIso;
        $tramos = TramoHorario::orderBy('orden')->get();

        if ($user->rol === 'alumno') {
            $cursoIds = $user->matriculas()->pluck('curso_id')->unique();
            $franjas = FranjaHoraria::with(['tramo', 'asignatura', 'teacher', 'aula', 'cursos.nivel'])
                ->whereHas('cursos', fn($q) => $q->whereIn('cursos.id', $cursoIds))
                ->where('dia_semana', $diaSemana)
                ->get()
                ->keyBy('tramo_id');
        } else {
            $franjas = FranjaHoraria::with(['tramo', 'asignatura', 'cursos.nivel', 'aula'])
                ->where('teacher_id', $user->id)
                ->where('dia_semana', $diaSemana)
                ->get()
                ->keyBy('tramo_id');
        }

        return view('livewire.horario.horario-hoy', [
            'tramos'    => $tramos,
            'franjas'   => $franjas,
            'diaSemana' => $diaSemana,
        ]);
    }
}