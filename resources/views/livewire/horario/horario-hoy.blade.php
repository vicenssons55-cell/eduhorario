<div class="flex h-full w-full flex-1 flex-col gap-4">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-semibold">Mi horario de hoy</h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400">
                {{ Carbon\Carbon::now()->isoFormat('dddd, D [de] MMMM') }}
            </p>
        </div>
    </div>

    @if($diaSemana >= 6)
        <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
            <p class="text-zinc-500 dark:text-zinc-400">Hoy es fin de semana. No hay clases.</p>
        </div>
    @elseif($tramos->isEmpty())
        <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
            <p class="text-zinc-500 dark:text-zinc-400">No hay tramos horarios configurados.</p>
        </div>
    @else
        <div class="rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900 overflow-hidden">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800">
                        <th class="px-4 py-3 text-left font-medium text-zinc-500 dark:text-zinc-400 w-32">Tramo</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-500 dark:text-zinc-400">Asignatura</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-500 dark:text-zinc-400">Aula</th>
                        @if(auth()->user()->rol !== 'alumno')
                            <th class="px-4 py-3 text-left font-medium text-zinc-500 dark:text-zinc-400">Curso</th>
                        @else
                            <th class="px-4 py-3 text-left font-medium text-zinc-500 dark:text-zinc-400">Profesor</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @foreach($tramos as $tramo)
                        @php $franja = $franjas->get($tramo->id) @endphp
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                            <td class="px-4 py-3">
                                <p class="font-medium">{{ $tramo->nombre ?? 'Tramo '.$tramo->orden }}</p>
                                <p class="text-xs text-zinc-400">{{ substr($tramo->hora_inicio, 0, 5) }} — {{ substr($tramo->hora_fin, 0, 5) }}</p>
                            </td>
                            @if($franja)
                                <td class="px-4 py-3 font-medium">{{ $franja->asignatura->nombre }}</td>
                                <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">{{ $franja->aula->nombre }}</td>
                                @if(auth()->user()->rol !== 'alumno')
                                    <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">
                                        {{ $franja->cursos->map(fn($c) => $c->nivel->nombre . ' ' . $c->grupo)->join(', ') }}
                                    </td>
                                @else
                                    <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">{{ $franja->teacher->name }}</td>
                                @endif
                            @else
                                <td colspan="3" class="px-4 py-3 text-zinc-400 italic">Libre</td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>