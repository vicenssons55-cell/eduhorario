<div class="flex flex-col gap-4 w-full">

    {{-- Cabecera --}}
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-semibold">Historial de cambios</h1>
        <flux:text class="text-sm text-zinc-500 dark:text-zinc-400">
            Últimas 3 semanas
        </flux:text>
    </div>

    {{-- Lista de modificaciones --}}
    <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 overflow-hidden">
        @if($modificaciones->isEmpty())
            <div class="px-4 py-8 text-center text-sm text-zinc-500 dark:text-zinc-400">
                No hay modificaciones en las últimas 3 semanas.
            </div>
        @else
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800">
                        <th class="px-4 py-3 text-left font-medium text-zinc-500 dark:text-zinc-400">Fecha</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-500 dark:text-zinc-400">Asignatura</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-500 dark:text-zinc-400">Tramo</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-500 dark:text-zinc-400">Aula</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-500 dark:text-zinc-400">Tipo</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-500 dark:text-zinc-400">Estado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @foreach($modificaciones as $mod)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors
                            {{ $mod->revertida ? 'opacity-50' : '' }}">
                            <td class="px-4 py-3">
                                {{ \Carbon\Carbon::parse($mod->fecha)->isoFormat('ddd D MMM') }}
                            </td>
                            <td class="px-4 py-3 font-medium">
                                {{ $mod->franja?->asignatura->nombre ?? '—' }}
                            </td>
                            <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">
                                {{ $mod->franja?->tramo->nombre ?? '—' }}
                            </td>
                            <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">
                                {{ $mod->franja?->aula->nombre ?? '—' }}
                            </td>
                            <td class="px-4 py-3">
                                @php
                                    $colores = [
                                        'cancelada'    => 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300',
                                        'evento'       => 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300',
                                        'desplazada'   => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300',
                                        'sesion_extra' => 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300',
                                    ];
                                    $etiquetas = [
                                        'cancelada'    => 'Cancelada',
                                        'evento'       => 'Evento',
                                        'desplazada'   => 'Desplazada',
                                        'sesion_extra' => 'Sesión extra',
                                    ];
                                @endphp
                                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium
                                    {{ $colores[$mod->estado] ?? '' }}">
                                    {{ $etiquetas[$mod->estado] ?? $mod->estado }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                @if($mod->revertida)
                                    <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium bg-zinc-100 text-zinc-500 dark:bg-zinc-700 dark:text-zinc-400">
                                        Revertida
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300">
                                        Activa
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- Paginación --}}
            @if($modificaciones->hasPages())
                <div class="px-4 py-3 border-t border-zinc-200 dark:border-zinc-700">
                    {{ $modificaciones->links() }}
                </div>
            @endif
        @endif
    </div>
</div>