<div class="flex flex-col gap-4 w-full">

    {{-- Cabecera --}}
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-semibold">Horario base</h1>
        <flux:text class="text-sm text-zinc-500 dark:text-zinc-400">
            Sin modificaciones aplicadas
        </flux:text>
    </div>

    {{-- Tabla --}}
    <div class="overflow-x-auto rounded-xl border border-zinc-200 dark:border-zinc-700">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800">
                    <th class="px-3 py-3 text-left font-medium text-zinc-500 dark:text-zinc-400 w-24">Tramo</th>
                    @foreach($dias as $num => $nombre)
                        <th class="px-3 py-3 text-center font-medium text-zinc-500 dark:text-zinc-400">
                            {{ $nombre }}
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
                        @foreach($dias as $num => $nombre)
                            @php
                                $franja = $franjas->get($num)?->firstWhere('tramo_id', $tramo->id);
                            @endphp
                            <td class="px-2 py-1 text-center align-middle">
                                @if($franja)
                                    <div
                                        wire:click="seleccionarFranja({{ $franja->id }})"
                                        class="w-full rounded-lg px-2 py-2 text-left transition-colors bg-transparent dark:bg-zinc-700/50 hover:bg-zinc-200 dark:hover:bg-zinc-700"
                                    >
                                        <p class="text-xs font-medium truncate">{{ $franja->asignatura->nombre }}</p>
                                        <p class="text-xs text-zinc-500 dark:text-zinc-400 truncate">
                                            @if(auth()->user()->rol === 'alumno')
                                                {{ $franja->aula->nombre }}
                                            @else
                                                {{ $franja->cursos->map(fn($c) => $c->nivel->nombre . ' ' . $c->grupo)->join(', ') }}
                                            @endif
                                        </p>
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
    <flux:modal name="detalle-franja-base" class="max-w-sm">
        @if($franjaSeleccionada)
            <div class="space-y-4">
                <div>
                    <flux:heading>{{ $franjaSeleccionada['asignatura'] }}</flux:heading>
                    <flux:subheading>{{ $franjaSeleccionada['dia'] }}</flux:subheading>
                </div>
                <flux:separator />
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
            </div>
        @endif
    </flux:modal>
</div>