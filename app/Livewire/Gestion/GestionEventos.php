<?php

namespace App\Livewire\Gestion;

use App\Models\Aula;
use App\Models\Evento;
use App\Models\TramoHorario;
use Livewire\Component;

class GestionEventos extends Component
{
    public string $titulo = '';
    public string $descripcion = '';
    public string $tipo = 'otro';
    public string $fecha = '';
    public ?int $tramo_inicio_id = null;
    public ?int $tramo_fin_id = null;
    public ?int $aula_id = null;

    protected function rules(): array
    {
        return [
            'titulo'          => 'required|string|max:255',
            'descripcion'     => 'nullable|string',
            'tipo'            => 'required|in:charla,excursion,acto,otro',
            'fecha'           => 'required|date|after_or_equal:today',
            'tramo_inicio_id' => 'required|exists:tramos_horarios,id',
            'tramo_fin_id'    => 'required|exists:tramos_horarios,id|gte:tramo_inicio_id',
            'aula_id'         => 'nullable|exists:aulas,id',
        ];
    }

    protected function messages(): array
    {
        return [
            'titulo.required'          => 'El título es obligatorio.',
            'tipo.required'            => 'El tipo es obligatorio.',
            'fecha.required'           => 'La fecha es obligatoria.',
            'fecha.after_or_equal'     => 'La fecha debe ser hoy o posterior.',
            'tramo_inicio_id.required' => 'El tramo de inicio es obligatorio.',
            'tramo_fin_id.required'    => 'El tramo de fin es obligatorio.',
            'tramo_fin_id.gte'         => 'El tramo de fin debe ser igual o posterior al de inicio.',
        ];
    }

    public function crear(): void
    {
        $this->validate();

        Evento::create([
            'titulo'          => $this->titulo,
            'descripcion'     => $this->descripcion,
            'tipo'            => $this->tipo,
            'fecha'           => $this->fecha,
            'tramo_inicio_id' => $this->tramo_inicio_id,
            'tramo_fin_id'    => $this->tramo_fin_id,
            'aula_id'         => $this->aula_id,
            'created_by'      => auth()->id(),
        ]);

        $this->reset(['titulo', 'descripcion', 'tipo', 'fecha', 'tramo_inicio_id', 'tramo_fin_id', 'aula_id']);
        $this->dispatch('close-modal', name: 'crear-evento');
        $this->dispatch('evento-creado');
    }

    public function render()
    {
        $tramos = TramoHorario::orderBy('orden')->get();
        $aulas = Aula::orderBy('nombre')->get();
        $eventos = Evento::with(['tramoInicio', 'tramoFin', 'aula'])
            ->orderBy('fecha')
            ->get();

        return view('livewire.gestion.gestion-eventos', [
            'tramos' => $tramos,
            'aulas'  => $aulas,
            'eventos' => $eventos,
        ]);
    }
}