<div class="flex flex-col gap-6 w-full">

    {{-- Cabecera --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-semibold">Eventos</h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400">Gestiona los eventos que afectan al horario</p>
        </div>
        <flux:modal.trigger name="crear-evento">
            <flux:button icon="plus" variant="primary">Nuevo evento</flux:button>
        </flux:modal.trigger>
    </div>

    {{-- Lista de eventos --}}
    @if($eventos->isEmpty())
        <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6">
            <p class="text-zinc-500 dark:text-zinc-400">No hay eventos creados.</p>
        </div>
    @else
        <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 overflow-hidden">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800">
                        <th class="px-4 py-3 text-left font-medium text-zinc-500 dark:text-zinc-400">Título</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-500 dark:text-zinc-400">Tipo</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-500 dark:text-zinc-400">Fecha</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-500 dark:text-zinc-400">Tramos</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-500 dark:text-zinc-400">Aula</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @foreach($eventos as $evento)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                            <td class="px-4 py-3">
                                <p class="font-medium">{{ $evento->titulo }}</p>
                                @if($evento->descripcion)
                                    <p class="text-xs text-zinc-400 truncate max-w-xs">{{ $evento->descripcion }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium
                                    bg-zinc-100 dark:bg-zinc-700 text-zinc-700 dark:text-zinc-300">
                                    {{ ucfirst($evento->tipo) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">
                                {{ \Carbon\Carbon::parse($evento->fecha)->isoFormat('D MMM YYYY') }}
                            </td>
                            <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">
                                {{ $evento->tramoInicio->nombre ?? 'Tramo '.$evento->tramoInicio->orden }}
                                @if($evento->tramo_inicio_id !== $evento->tramo_fin_id)
                                    → {{ $evento->tramoFin->nombre ?? 'Tramo '.$evento->tramoFin->orden }}
                                @endif
                            </td>
                            <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">
                                {{ $evento->aula?->nombre ?? '—' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    {{-- Modal crear evento --}}
    <flux:modal name="crear-evento" class="max-w-lg">
        <div class="space-y-4">
            <div>
                <flux:heading>Nuevo evento</flux:heading>
                <flux:subheading>Rellena los datos del evento</flux:subheading>
            </div>
            <flux:separator />

            <flux:field>
                <flux:label>Título</flux:label>
                <flux:input wire:model="titulo" placeholder="Nombre del evento" />
                <flux:error name="titulo" />
            </flux:field>

            <flux:field>
                <flux:label>Descripción</flux:label>
                <flux:textarea wire:model="descripcion" placeholder="Descripción opcional" rows="3" />
                <flux:error name="descripcion" />
            </flux:field>

            <div class="grid grid-cols-2 gap-4">
                <flux:field>
                    <flux:label>Tipo</flux:label>
                    <flux:select wire:model="tipo">
                        <flux:select.option value="charla">Charla</flux:select.option>
                        <flux:select.option value="excursion">Excursión</flux:select.option>
                        <flux:select.option value="acto">Acto</flux:select.option>
                        <flux:select.option value="otro">Otro</flux:select.option>
                    </flux:select>
                    <flux:error name="tipo" />
                </flux:field>

                <flux:field>
                    <flux:label>Fecha</flux:label>
                    <flux:input type="date" wire:model="fecha" />
                    <flux:error name="fecha" />
                </flux:field>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <flux:field>
                    <flux:label>Tramo inicio</flux:label>
                    <flux:select wire:model="tramo_inicio_id">
                        <flux:select.option value="">Selecciona...</flux:select.option>
                        @foreach($tramos as $tramo)
                            <flux:select.option value="{{ $tramo->id }}">
                                {{ $tramo->nombre ?? 'Tramo '.$tramo->orden }} ({{ substr($tramo->hora_inicio, 0, 5) }})
                            </flux:select.option>
                        @endforeach
                    </flux:select>
                    <flux:error name="tramo_inicio_id" />
                </flux:field>

                <flux:field>
                    <flux:label>Tramo fin</flux:label>
                    <flux:select wire:model="tramo_fin_id">
                        <flux:select.option value="">Selecciona...</flux:select.option>
                        @foreach($tramos as $tramo)
                            <flux:select.option value="{{ $tramo->id }}">
                                {{ $tramo->nombre ?? 'Tramo '.$tramo->orden }} ({{ substr($tramo->hora_fin, 0, 5) }})
                            </flux:select.option>
                        @endforeach
                    </flux:select>
                    <flux:error name="tramo_fin_id" />
                </flux:field>
            </div>

            <flux:field>
                <flux:label>Aula <span class="text-zinc-400">(opcional)</span></flux:label>
                <flux:select wire:model="aula_id">
                    <flux:select.option value="">Sin aula específica</flux:select.option>
                    @foreach($aulas as $aula)
                        <flux:select.option value="{{ $aula->id }}">{{ $aula->nombre }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:error name="aula_id" />
            </flux:field>

            <div class="flex justify-end gap-2 pt-2">
                <flux:modal.close>
                    <flux:button variant="ghost">Cancelar</flux:button>
                </flux:modal.close>
                <flux:button variant="primary" wire:click="crear">Crear evento</flux:button>
            </div>
        </div>
    </flux:modal>

</div>