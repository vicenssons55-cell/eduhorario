<div class="flex flex-col gap-4 w-full">

    {{-- Cabecera --}}
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-semibold">Gestión de permisos</h1>
    </div>

    {{-- Buscador --}}
    <flux:input
        wire:model.live="busqueda"
        icon="magnifying-glass"
        placeholder="Buscar por nombre, apellidos o email..."
    />

    {{-- Lista de usuarios --}}
    <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 overflow-hidden">
        @if($usuarios->isEmpty())
            <div class="px-4 py-8 text-center text-sm text-zinc-500 dark:text-zinc-400">
                No se encontraron usuarios.
            </div>
        @else
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800">
                        <th class="px-4 py-3 text-left font-medium text-zinc-500 dark:text-zinc-400">Nombre</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-500 dark:text-zinc-400">Email</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-500 dark:text-zinc-400">Rol</th>
                        <th class="px-4 py-3 text-left font-medium text-zinc-500 dark:text-zinc-400">Jerarquía</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @foreach($usuarios as $usuario)
                        <tr class="">
                            <td class="px-4 py-3 font-medium">
                                {{ $usuario->name }} {{ $usuario->apellidos }}
                            </td>
                            <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">
                                {{ $usuario->email }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium
                                    {{ $usuario->rol === 'profesor'
                                        ? 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300'
                                        : 'bg-zinc-100 text-zinc-600 dark:bg-zinc-700 dark:text-zinc-300' }}">
                                    {{ ucfirst($usuario->rol) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400">
                                {{ $usuario->jerarquia }}
                            </td>
                            <td class="px-4 py-3 text-right">
                                <flux:button
                                    variant="ghost"
                                    size="sm"
                                    wire:click="seleccionarUsuario({{ $usuario->id }})"
                                >
                                    Gestionar
                                </flux:button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @if($usuarios->hasPages())
                <div class="px-4 py-3 border-t border-zinc-200 dark:border-zinc-700">
                    {{ $usuarios->links() }}
                </div>
            @endif
        @endif
    </div>

    {{-- Modal gestión de permisos --}}
    <flux:modal name="gestionar-permisos" class="max-w-lg">
        @if($usuarioSeleccionado)
            <div class="space-y-4">
                <div>
                    <flux:heading>{{ $usuarioSeleccionado['nombre'] }}</flux:heading>
                    <flux:subheading>{{ $usuarioSeleccionado['email'] }}</flux:subheading>
                </div>
                <flux:separator />

                @foreach($permisosUsuario as $grupo => $permisos)
                    <div class="space-y-2">
                        <p class="text-xs font-medium text-zinc-500 dark:text-zinc-400 uppercase tracking-wide">
                            {{ $grupo === 'profesor' ? 'Permisos de profesor' : 'Permisos de alumno' }}
                        </p>
                        <div class="space-y-1">
                            @foreach($permisos as $permiso)
                                <div class="flex items-center justify-between rounded-lg px-3 py-2
                                    {{ $permiso['activo']
                                        ? 'bg-blue-50 dark:bg-blue-900/20'
                                        : 'bg-zinc-50 dark:bg-zinc-800/50' }}">
                                    <div>
                                        <p class="text-sm font-medium">{{ $permiso['descripcion'] }}</p>
                                        <p class="text-xs text-zinc-400">{{ $permiso['nombre'] }}</p>
                                    </div>
                                    <flux:button
                                        variant="{{ $permiso['activo'] ? 'danger' : 'primary' }}"
                                        size="sm"
                                        wire:click="togglePermiso({{ $permiso['id'] }})"
                                    >
                                        {{ $permiso['activo'] ? 'Revocar' : 'Conceder' }}
                                    </flux:button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <flux:separator />
                @endforeach
            </div>
        @endif
    </flux:modal>

</div>