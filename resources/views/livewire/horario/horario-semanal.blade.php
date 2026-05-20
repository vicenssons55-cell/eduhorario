<div class="flex flex-col gap-4 w-full">

    {{-- Cabecera con navegación --}}
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-semibold">Horario semanal</h1>
        <div class="flex items-center gap-2">
            <flux:button
                icon="chevron-left"
                variant="ghost"
                wire:click="semanaAnterior"
                :disabled="$semanaOffset === 0"
            />
            <span class="text-sm text-zinc-500 dark:text-zinc-400 min-w-40 text-center">
                {{ $inicioSemana->isoFormat('D MMM') }} – {{ $inicioSemana->copy()->addDays(4)->isoFormat('D MMM YYYY') }}
            </span>
            <flux:button
                icon="chevron-right"
                variant="ghost"
                wire:click="semanaSiguiente"
                :disabled="$semanaOffset === 2"
            />
        </div>
    </div>

    {{-- Tabla del horario --}}
    <div class="overflow-x-auto rounded-xl border border-zinc-200 dark:border-zinc-700">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800">
                    <th class="px-3 py-3 text-left font-medium text-zinc-500 dark:text-zinc-400 w-24">Tramo</th>
                    @foreach($diasSemana as $dia)
                        <th class="px-3 py-3 text-center font-medium text-zinc-500 dark:text-zinc-400">
                            <p>{{ $dia->isoFormat('ddd') }}</p>
                            <p class="text-xs font-normal {{ $dia->isToday() ? 'text-blue-500' : '' }}">
                                {{ $dia->isoFormat('D MMM') }}
                            </p>
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                @foreach($tramos as $tramo)
                    <tr class="divide-x divide-zinc-200 dark:divide-zinc-700">
                        <td class="px-3 py-2 bg-zinc-50 dark:bg-zinc-800">
                            <p class="font-medium text-xs">{{ $tramo->nombre ?? 'Tramo '.$tramo->orden }}</p>
                            <p class="text-xs text-zinc-400">{{ substr($tramo->hora_inicio, 0, 5) }}</p>
                        </td>
                        @foreach($diasSemana as $dia)
                            @php
                                $diaNum = $dia->dayOfWeekIso;
                                $fecha = $dia->toDateString();
                                $franja = $franjas->get($diaNum)?->firstWhere('tramo_id', $tramo->id);
                                $modificacion = $franja ? ($modificaciones->get($franja->id . '_' . $fecha)) : null;
                                $tieneModificacion = $modificacion && $modificacion->isNotEmpty();
                            @endphp
                            <td class="px-2 py-1 text-center align-middle">
                                @if($franja)
    @php
        $modificacion = $modificaciones->get($franja->id . '_' . $fecha)?->first();
        $tieneModificacion = $modificacion !== null;
        $esEvento = $tieneModificacion && $modificacion->estado === 'evento';
        $esCancelada = $tieneModificacion && $modificacion->estado === 'cancelada';
    @endphp
    <div
        wire:click="seleccionarFranja({{ $franja->id }}, '{{ $fecha }}')"
        class="w-full rounded-lg px-2 py-2 text-left transition-colors
            {{ $esEvento
                ? 'bg-amber-100 dark:bg-amber-900/40 hover:bg-amber-200 dark:hover:bg-amber-900/60'
                : ($esCancelada
                    ? 'bg-red-100 dark:bg-red-900/40 hover:bg-red-200 dark:hover:bg-red-900/60'
                    : ($tieneModificacion
                        ? 'bg-blue-100 dark:bg-blue-900/40 hover:bg-blue-200 dark:hover:bg-blue-900/60'
                        : 'bg-transparent dark:bg-zinc-700/50 hover:bg-zinc-200 dark:hover:bg-zinc-700')) }}"
    >
        @if($esEvento)
            <p class="text-xs font-medium truncate text-amber-700 dark:text-amber-300">
                {{ $modificacion->evento->titulo ?? 'Evento' }}
            </p>
            <p class="text-xs text-amber-600 dark:text-amber-400 truncate">
                {{ $franja->asignatura->nombre }}
            </p>
        @elseif($esCancelada)
            <p class="text-xs font-medium truncate text-red-700 dark:text-red-300">Cancelada</p>
            <p class="text-xs text-red-500 truncate">{{ $franja->asignatura->nombre }}</p>
        @else
            <p class="text-xs font-medium truncate">{{ $franja->asignatura->nombre }}</p>
            <p class="text-xs text-zinc-500 dark:text-zinc-400 truncate">
                @if(auth()->user()->rol === 'alumno')
                    {{ $franja->aula->nombre }}
                @else
                    {{ $franja->cursos->map(fn($c) => $c->nivel->nombre . ' ' . $c->grupo)->join(', ') }}
                @endif
            </p>
        @endif
    </div>
@endif
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

{{-- Modal de detalle --}}
<flux:modal name="detalle-franja" class="max-w-md">
    @if($franjaSeleccionada)
        <div class="space-y-4">

            {{-- Cabecera --}}
            <div>
                <flux:heading>{{ $franjaSeleccionada['asignatura'] }}</flux:heading>
                <flux:subheading>{{ $franjaSeleccionada['fecha'] }}</flux:subheading>
            </div>

            <flux:separator />

            {{-- Información --}}
            <div class="grid grid-cols-2 gap-3 text-sm">
                <div>
                    <p class="text-zinc-500 dark:text-zinc-400">Hora</p>
                    <p class="font-medium">{{ $franjaSeleccionada['hora_inicio'] }} — {{ $franjaSeleccionada['hora_fin'] }}</p>
                </div>
                <div>
                    <p class="text-zinc-500 dark:text-zinc-400">Aula</p>
                    <p class="font-medium">{{ $franjaSeleccionada['aula'] }}</p>
                </div>
                <div>
                    <p class="text-zinc-500 dark:text-zinc-400">Profesor</p>
                    <p class="font-medium">{{ $franjaSeleccionada['profesor'] }}</p>
                </div>
                <div>
                    <p class="text-zinc-500 dark:text-zinc-400">Curso</p>
                    <p class="font-medium">{{ $franjaSeleccionada['cursos'] }}</p>
                </div>
            </div>

            {{-- Modificación activa --}}
            @if($franjaSeleccionada['modificacion'])
                <div class="rounded-lg bg-blue-50 dark:bg-blue-900/40 px-3 py-2 text-sm">
                    <p class="font-medium text-blue-700 dark:text-blue-300">
                        Modificación: {{ $franjaSeleccionada['modificacion'] }}
                    </p>
                </div>
            @endif

            {{-- Botón de nueva modificación (solo profesores, solo fechas futuras) --}}
            @if($franjaSeleccionada['puede_modificar'] && !$franjaSeleccionada['fecha_pasada'])
                <flux:separator />
                <flux:button variant="ghost" icon="pencil-square" class="w-full">
                    Añadir modificación
                </flux:button>
            @endif

            <flux:separator />

            {{-- Anotaciones existentes --}}
            @if($franjaSeleccionada['anotaciones']->isNotEmpty())
                <div class="space-y-2">
                    <p class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Anotaciones</p>
                    @foreach($franjaSeleccionada['anotaciones'] as $anotacion)
                        <div class="rounded-lg px-3 py-2 text-sm
                            {{ $anotacion->publica
                                ? 'bg-amber-50 dark:bg-amber-900/30'
                                : 'bg-zinc-100 dark:bg-zinc-700/50' }}">
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-1">
                                {{ $anotacion->user->name }}
                                {{ $anotacion->publica ? '· Pública' : '· Privada' }}
                            </p>
                            <p>{{ $anotacion->contenido }}</p>
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- Nueva anotación --}}
            <div class="space-y-2">
                <p class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Nueva anotación</p>
                <flux:textarea
                    wire:model="nuevaAnotacion"
                    placeholder="Escribe una anotación..."
                    rows="2"
                />
                <div class="flex items-center justify-between">
                    @if(auth()->user()->tienePermiso('crear_anotaciones_publicas'))
                        <flux:checkbox wire:model="anotacionPublica" label="Hacer pública" />
                    @else
                        <span></span>
                    @endif
                    <flux:button
                        variant="primary"
                        wire:click="guardarAnotacion"
                        :disabled="empty(trim($nuevaAnotacion))"
                    >
                        Guardar
                    </flux:button>
                </div>
            </div>

        </div>
    @endif
</flux:modal>

</div>