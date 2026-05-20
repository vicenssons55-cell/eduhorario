<div class="flex h-full w-full flex-1 flex-col gap-4">
 
    {{-- Cabecera --}}
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-semibold dark:text-white">Gestión de eventos</h1>
        @if(!$mostrarFormulario)
            <flux:button wire:click="abrirFormulario" variant="primary" icon="plus">
                Nuevo evento
            </flux:button>
        @endif
    </div>
 
    {{-- Formulario --}}
    @if($mostrarFormulario)
    <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
        <h2 class="mb-4 text-base font-semibold dark:text-white">
            {{ $editandoId ? 'Editar evento' : 'Nuevo evento' }}
        </h2>
 
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
 
            {{-- Título --}}
            <div class="sm:col-span-2">
                <flux:input
                    wire:model="titulo"
                    label="Título"
                    placeholder="Nombre del evento"
                />
                @error('titulo') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>
 
            {{-- Descripción --}}
            <div class="sm:col-span-2">
                <flux:textarea
                    wire:model="descripcion"
                    label="Descripción"
                    placeholder="Descripción opcional"
                    rows="3"
                />
                @error('descripcion') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>
 
            {{-- Tipo --}}
            <div>
                <flux:select wire:model="tipo" label="Tipo">
                    <option value="">-- Selecciona un tipo --</option>
                    <option value="charla">Charla</option>
                    <option value="excursion">Excursión</option>
                    <option value="acto">Acto</option>
                    <option value="otro">Otro</option>
                </flux:select>
                @error('tipo') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>
 
            {{-- Fecha --}}
            <div>
                <flux:input
                    wire:model="fecha"
                    type="date"
                    label="Fecha"
                />
                @error('fecha') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>
 
            {{-- Tramo inicio --}}
            <div>
                <flux:select wire:model="tramo_inicio_id" label="Tramo inicio">
                    <option value="">-- Selecciona tramo --</option>
                    @foreach($tramos as $tramo)
                        <option value="{{ $tramo->id }}">
                            {{ $tramo->nombre ?? $tramo->hora_inicio }} ({{ $tramo->hora_inicio }})
                        </option>
                    @endforeach
                </flux:select>
                @error('tramo_inicio_id') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>
 
            {{-- Tramo fin --}}
            <div>
                <flux:select wire:model="tramo_fin_id" label="Tramo fin">
                    <option value="">-- Selecciona tramo --</option>
                    @foreach($tramos as $tramo)
                        <option value="{{ $tramo->id }}">
                            {{ $tramo->nombre ?? $tramo->hora_inicio }} ({{ $tramo->hora_fin }})
                        </option>
                    @endforeach
                </flux:select>
                @error('tramo_fin_id') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>

            {{-- Curso (opcional) --}}
            <div>
                <flux:select wire:model="curso_id" label="Curso afectado (opcional)">
                    <option value="">-- Todos los cursos --</option>
                    @foreach($cursos as $curso)
                        <option value="{{ $curso->id }}">
                            {{ $curso->nivel->nombre }} {{ $curso->grupo }}
                        </option>
                    @endforeach
                </flux:select>
                @error('curso_id') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>

            {{-- Aula (opcional) --}}
            <div>
                <flux:select wire:model="aula_id" label="Aula (opcional)">
                    <option value="">-- Sin aula --</option>
                    @foreach($aulas as $aula)
                        <option value="{{ $aula->id }}">{{ $aula->nombre }} ({{ $aula->codigo }})</option>
                    @endforeach
                </flux:select>
                @error('aula_id') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>
 
        </div>
 
        {{-- Botones --}}
        <div class="mt-6 flex gap-3">
            <flux:button wire:click="guardar" variant="primary">
                {{ $editandoId ? 'Actualizar' : 'Crear evento' }}
            </flux:button>
            <flux:button wire:click="cancelar" variant="ghost">
                Cancelar
            </flux:button>
        </div>
    </div>
    @endif
 
    {{-- Listado --}}
    <div class="rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
        @if($eventos->isEmpty())
            <p class="p-6 text-sm text-zinc-500 dark:text-zinc-400">No hay eventos creados todavía.</p>
        @else
            <table class="w-full text-sm">
                <thead class="border-b border-zinc-200 dark:border-zinc-700">
                    <tr class="text-left text-zinc-500 dark:text-zinc-400">
                        <th class="px-4 py-3 font-medium">Título</th>
                        <th class="px-4 py-3 font-medium">Tipo</th>
                        <th class="px-4 py-3 font-medium">Fecha</th>
                        <th class="px-4 py-3 font-medium">Tramos</th>
                        <th class="px-4 py-3 font-medium">Aula</th>
                        <th class="px-4 py-3 font-medium">Curso</th>
                        <th class="px-4 py-3 font-medium"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @foreach($eventos as $evento)
                    <tr class="dark:text-zinc-200">
                        <td class="px-4 py-3 font-medium">{{ $evento->titulo }}</td>
                        <td class="px-4 py-3 capitalize">{{ $evento->tipo }}</td>
                        <td class="px-4 py-3">{{ \Carbon\Carbon::parse($evento->fecha)->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">
                            {{ $evento->tramoInicio->hora_inicio ?? '-' }} – {{ $evento->tramoFin->hora_fin ?? '-' }}
                        </td>
                        <td class="px-4 py-3">{{ $evento->aula->nombre ?? '—' }}</td>
                        <td class="px-4 py-3">{{ $evento->curso ? $evento->curso->nivel->nombre . ' ' . $evento->curso->grupo : 'Todos' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex gap-2">
                                <flux:button wire:click="editar({{ $evento->id }})" size="sm" variant="ghost" icon="pencil" />
                                <flux:button wire:click="eliminar({{ $evento->id }})" size="sm" variant="ghost" icon="trash" wire:confirm="¿Eliminar este evento?" />
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
