<?php
 
namespace App\Livewire\Gestion;
 
use App\Models\Aula;
use App\Models\Evento;
use App\Models\TramoHorario;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
 
class Eventos extends Component
{
    public string $titulo = '';
    public string $descripcion = '';
    public string $tipo = '';
    public string $fecha = '';
    public ?int $tramo_inicio_id = null;
    public ?int $tramo_fin_id = null;
    public ?int $aula_id = null;
    public ?int $curso_id = null;
 
    public bool $mostrarFormulario = false;
    public ?int $editandoId = null;
 
    protected function rules(): array
    {
        return [
            'titulo'          => 'required|string|max:255',
            'descripcion'     => 'nullable|string',
            'tipo'            => 'required|in:charla,excursion,acto,otro',
            'fecha'           => 'required|date',
            'tramo_inicio_id' => 'required|exists:tramos_horarios,id',
            'tramo_fin_id'    => 'required|exists:tramos_horarios,id',
            'aula_id'         => 'nullable|exists:aulas,id',
            'curso_id'        => 'nullable|exists:cursos,id',
        ];
    }
 
    public function abrirFormulario(): void
    {
        $this->resetFormulario();
        $this->mostrarFormulario = true;
    }
 
    public function cancelar(): void
    {
        $this->resetFormulario();
        $this->mostrarFormulario = false;
    }
 
    public function guardar(): void
{
    $this->validate();

    $datos = [
        'titulo'          => $this->titulo,
        'descripcion'     => $this->descripcion ?: null,
        'tipo'            => $this->tipo,
        'fecha'           => $this->fecha,
        'tramo_inicio_id' => $this->tramo_inicio_id,
        'tramo_fin_id'    => $this->tramo_fin_id,
        'aula_id'         => $this->aula_id ?: null,
        'curso_id'        => $this->curso_id ?: null,
        'created_by'      => Auth::id(),
    ];

    if ($this->editandoId) {
        $evento = Evento::findOrFail($this->editandoId);
        $evento->update($datos);

        // Eliminar modificaciones anteriores de este evento
        \App\Models\ModificacionHorario::where('evento_id', $evento->id)->delete();
    } else {
        $evento = Evento::create($datos);
    }

    // Buscar tramos afectados entre inicio y fin
    $tramosAfectados = \App\Models\TramoHorario::whereBetween('orden', [
        \App\Models\TramoHorario::find($this->tramo_inicio_id)->orden,
        \App\Models\TramoHorario::find($this->tramo_fin_id)->orden,
    ])->pluck('id');

    // Buscar el día de la semana de la fecha
    $diaSemana = \Carbon\Carbon::parse($this->fecha)->dayOfWeekIso;

    // Buscar franjas afectadas ese día en esos tramos
    $franjasAfectadas = \App\Models\FranjaHoraria::where('dia_semana', $diaSemana)
    ->whereIn('tramo_id', $tramosAfectados)
    ->when($this->curso_id, fn($q) =>
        $q->whereHas('cursos', fn($q2) => $q2->where('cursos.id', $this->curso_id))
    )
    ->get();

    \Log::info('Franjas afectadas: ' . $franjasAfectadas->count());
    \Log::info('Dia semana: ' . $diaSemana);
    \Log::info('Tramos afectados: ' . $tramosAfectados->toJson());

    // Crear modificación para cada franja afectada
    foreach ($franjasAfectadas as $franja) {
        \App\Models\ModificacionHorario::create([
            'franja_id'  => $franja->id,
            'fecha'      => $this->fecha,
            'estado'     => 'evento',
            'evento_id'  => $evento->id,
            'revertida'  => false,
            'created_by' => Auth::id(),
        ]);
    }

    $this->resetFormulario();
    $this->mostrarFormulario = false;
}
 
    public function editar(int $id): void
    {
        $evento = Evento::findOrFail($id);
        $this->editandoId      = $evento->id;
        $this->titulo          = $evento->titulo;
        $this->descripcion     = $evento->descripcion ?? '';
        $this->tipo            = $evento->tipo;
        $this->fecha           = $evento->fecha;
        $this->tramo_inicio_id = $evento->tramo_inicio_id;
        $this->tramo_fin_id    = $evento->tramo_fin_id;
        $this->aula_id         = $evento->aula_id;
        $this->curso_id        = $evento->curso_id;
        $this->mostrarFormulario = true;
    }
 
    public function eliminar(int $id): void
    {
        Evento::findOrFail($id)->delete();
    }
 
    private function resetFormulario(): void
    {
        $this->titulo          = '';
        $this->descripcion     = '';
        $this->tipo            = '';
        $this->fecha           = '';
        $this->tramo_inicio_id = null;
        $this->tramo_fin_id    = null;
        $this->aula_id         = null;
        $this->editandoId      = null;
        $this->curso_id        = null;
        $this->resetErrorBag();
    }
 
    public function render()
    {
        return view('livewire.gestion.eventos', [
            'eventos' => Evento::with(['tramoInicio', 'tramoFin', 'aula'])->orderBy('fecha')->get(),
            'tramos'  => TramoHorario::orderBy('orden')->get(),
            'aulas'   => Aula::orderBy('nombre')->get(),
            'cursos'  => \App\Models\Curso::with('nivel')->orderBy('id')->get(),
        ]);
    }
}