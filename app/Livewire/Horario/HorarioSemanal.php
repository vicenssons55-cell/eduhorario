<?php

namespace App\Livewire\Horario;

use App\Models\AnotacionPersonal;
use App\Models\FranjaHoraria;
use App\Models\ModificacionHorario;
use App\Models\TramoHorario;
use Illuminate\Support\Carbon;
use Livewire\Component;

class HorarioSemanal extends Component
{
    public int $semanaOffset = 0;
    public $franjaSeleccionada = null;
    public string $nuevaAnotacion = '';
    public bool $anotacionPublica = false;

    public function getSemanaActual(): Carbon
    {
        return Carbon::now()->startOfWeek()->addWeeks($this->semanaOffset);
    }

    public function semanaAnterior(): void
    {
        if ($this->semanaOffset > 0) $this->semanaOffset--;
    }

    public function semanaSiguiente(): void
    {
        if ($this->semanaOffset < 2) $this->semanaOffset++;
    }

    public function seleccionarFranja(int $franjaId, string $fecha): void
    {
        $user = auth()->user();
        $franja = FranjaHoraria::with(['tramo', 'asignatura', 'teacher', 'aula', 'cursos'])
            ->findOrFail($franjaId);

        $modificacion = ModificacionHorario::where('franja_id', $franjaId)
            ->whereDate('fecha', $fecha)
            ->where('revertida', false)
            ->first();

        // Anotaciones: propias privadas + todas las públicas
        $anotaciones = AnotacionPersonal::where('franja_id', $franjaId)
            ->whereDate('fecha', $fecha)
            ->where(fn($q) => $q
                ->where('user_id', $user->id)
                ->orWhere('publica', true)
            )
            ->with('user')
            ->get();

        // Permisos de modificación
        $esSuClase = $franja->teacher_id === $user->id;
        $puedeModificar = $user->rol === 'profesor' && (
            ($esSuClase && $user->tienePermiso('modificar_horario_propio')) ||
            $user->tienePermiso('modificar_horario_ajeno')
        );

        $this->franjaSeleccionada = [
            'id'           => $franjaId,
            'fecha_raw'    => $fecha,
            'asignatura'   => $franja->asignatura->nombre,
            'aula'         => $franja->aula->nombre,
            'profesor'     => $franja->teacher->name . ' ' . $franja->teacher->apellidos,
            'cursos'       => $franja->cursos->pluck('grupo')->join(', '),
            'hora_inicio'  => substr($franja->tramo->hora_inicio, 0, 5),
            'hora_fin'     => substr($franja->tramo->hora_fin, 0, 5),
            'fecha'        => Carbon::parse($fecha)->isoFormat('dddd, D [de] MMMM'),
            'modificacion' => $modificacion?->estado ?? null,
            'anotaciones'  => $anotaciones,
            'puede_modificar' => $puedeModificar,
            'fecha_pasada' => Carbon::parse($fecha)->isPast(),
        ];

        $this->nuevaAnotacion = '';
        $this->anotacionPublica = false;

        $this->dispatch('open-modal', name: 'detalle-franja');
    }

    public function guardarAnotacion(): void
    {
        if (empty(trim($this->nuevaAnotacion))) return;

        $user = auth()->user();
        $esPublica = $this->anotacionPublica && $user->tienePermiso('crear_anotaciones_publicas');

        AnotacionPersonal::create([
            'user_id'   => $user->id,
            'franja_id' => $this->franjaSeleccionada['id'],
            'fecha'     => $this->franjaSeleccionada['fecha_raw'],
            'contenido' => trim($this->nuevaAnotacion),
            'publica'   => $esPublica,
        ]);

        // Recargar anotaciones
        $this->seleccionarFranja(
            $this->franjaSeleccionada['id'],
            $this->franjaSeleccionada['fecha_raw']
        );
    }

    public function render()
    {
        $user = auth()->user();
        $inicioSemana = $this->getSemanaActual();
        $tramos = TramoHorario::orderBy('orden')->get();

        $diasSemana = collect(range(0, 4))->map(fn($i) => $inicioSemana->copy()->addDays($i));

        $modificaciones = ModificacionHorario::with('evento')
    ->whereBetween('fecha', [
        $inicioSemana,
        $inicioSemana->copy()->addDays(4)
    ])
    ->where('revertida', false)
    ->get()
    ->groupBy(fn($m) => $m->franja_id . '_' . $m->fecha->toDateString());

        if ($user->rol === 'alumno') {
            $cursoIds = $user->matriculas()->pluck('curso_id')->unique();
            $franjas = FranjaHoraria::with(['tramo', 'asignatura', 'aula', 'teacher', 'cursos.nivel'])
                ->whereHas('cursos', fn($q) => $q->whereIn('cursos.id', $cursoIds))
                ->get()
                ->groupBy('dia_semana');
        } else {
            $franjas = FranjaHoraria::with(['tramo', 'asignatura', 'cursos.nivel', 'aula'])
                ->where('teacher_id', $user->id)
                ->get()
                ->groupBy('dia_semana');
        }

        return view('livewire.horario.horario-semanal', [
            'tramos'          => $tramos,
            'diasSemana'      => $diasSemana,
            'franjas'         => $franjas,
            'modificaciones'  => $modificaciones,
            'inicioSemana'    => $inicioSemana,
        ]);
    }
}