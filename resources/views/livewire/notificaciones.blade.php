<div class="flex flex-col gap-4 w-full">

    {{-- Cabecera fija --}}
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-semibold">Notificaciones</h1>
        <div class="flex items-center gap-2">
            @if($notificaciones->isNotEmpty())
                <flux:button variant="ghost" wire:click="marcarTodasLeidas">
                    Marcar todas como leídas
                </flux:button>
            @endif
            <flux:button
                icon="adjustments-horizontal"
                variant="ghost"
                wire:click="$set('mostrandoPreferencias', true)"
            >
                Preferencias
            </flux:button>
        </div>
    </div>

    {{-- Lista de notificaciones --}}
    <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 overflow-hidden">
        @if($notificaciones->isEmpty())
            <div class="px-4 py-8 text-center text-sm text-zinc-500 dark:text-zinc-400">
                No tienes notificaciones.
            </div>
        @else
            <div class="divide-y divide-zinc-200 dark:divide-zinc-700">
                @foreach($notificaciones as $notificacion)
                    @php
                        $datos = $notificacion->data;
                        $leida = $notificacion->read_at !== null;
                    @endphp
                    <div class="flex items-start gap-3 px-4 py-3 transition-colors
                        {{ $leida ? 'bg-white dark:bg-zinc-900' : 'bg-blue-50 dark:bg-blue-900/20' }}">

                        {{-- Indicador de no leída --}}
                        <div class="mt-1.5 shrink-0">
                            @if(!$leida)
                                <div class="w-2 h-2 rounded-full bg-blue-500"></div>
                            @else
                                <div class="w-2 h-2"></div>
                            @endif
                        </div>

                        {{-- Contenido --}}
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium">
                                {{ $datos['titulo'] ?? 'Notificación' }}
                            </p>
                            <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-0.5">
                                {{ $datos['mensaje'] ?? '' }}
                            </p>
                            <div class="flex items-center gap-2 mt-1 text-xs text-zinc-400 dark:text-zinc-500">
                                @if(isset($datos['dia_afectado']))
                                    <span>📅 {{ \Carbon\Carbon::parse($datos['dia_afectado'])->isoFormat('dddd D [de] MMMM') }}</span>
                                    <span>·</span>
                                @endif
                                @if(isset($datos['tramo']))
                                    <span>🕐 {{ $datos['tramo'] }}</span>
                                    <span>·</span>
                                @endif
                                <span>{{ $notificacion->created_at->diffForHumans() }}</span>
                            </div>
                        </div>

                        {{-- Marcar como leída --}}
                        @if(!$leida)
                            <flux:button
                                variant="ghost"
                                size="sm"
                                wire:click="marcarLeida('{{ $notificacion->id }}')"
                            >
                                ✓
                            </flux:button>
                        @endif
                    </div>
                @endforeach
            </div>

            {{-- Paginación --}}
            @if($notificaciones->hasPages())
                <div class="px-4 py-3 border-t border-zinc-200 dark:border-zinc-700">
                    {{ $notificaciones->links() }}
                </div>
            @endif
        @endif
    </div>

    {{-- Modal preferencias --}}
    <flux:modal name="preferencias-notificacion" class="max-w-sm">
        <div class="space-y-4">
            <flux:heading>Preferencias de notificación</flux:heading>
            <flux:separator />
            <div class="flex items-center gap-3 text-sm flex-wrap">
                <span>Se te avisará</span>
                <flux:select wire:model="antelacionDias" class="w-auto">
                    <flux:select.option value="0">el mismo día</flux:select.option>
                    <flux:select.option value="1">1 día antes</flux:select.option>
                    <flux:select.option value="2">2 días antes</flux:select.option>
                    <flux:select.option value="3">3 días antes</flux:select.option>
                    <flux:select.option value="7">1 semana antes</flux:select.option>
                </flux:select>
                <span>del cambio.</span>
            </div>
            <flux:separator />
            <div class="flex justify-end gap-2">
                <flux:button variant="ghost" wire:click="$set('mostrandoPreferencias', false)">
                    Cancelar
                </flux:button>
                <flux:button variant="primary" wire:click="guardarPreferencias">
                    Guardar
                </flux:button>
            </div>
        </div>
    </flux:modal>

    {{-- Abrir modal cuando mostrandoPreferencias cambia --}}
    <div x-data x-init="
        $wire.on('preferencias-updated', () => {});
    " wire:ignore></div>

    @if($mostrandoPreferencias)
        <div x-data x-init="$dispatch('open-modal', { name: 'preferencias-notificacion' })"></div>
    @endif

</div>