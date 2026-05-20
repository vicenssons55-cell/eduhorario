<?php

namespace App\Livewire\Horario;

use App\Models\ModificacionHorario;
use Livewire\Component;
use Livewire\WithPagination;

class Historial extends Component
{
    use WithPagination;

    public function render()
    {
        $user = auth()->user();
        $tresSemanasAtras = now()->subWeeks(3)->startOfWeek();
        $hoy = now();

        $modificaciones = ModificacionHorario::with([
                'franja.asignatura',
                'franja.tramo',
                'franja.aula',
                'franja.cursos',
            ])
            ->where(function($q) use ($user) {
                if (!$user->tienePermiso('ver_historial_horarios')) {
                    $q->where('created_by', $user->id);
                }
            })
            ->whereBetween('fecha', [$tresSemanasAtras, $hoy])
            ->orderByDesc('fecha')
            ->paginate(15);

        return view('livewire.horario.historial', [
            'modificaciones' => $modificaciones,
        ]);
    }
}