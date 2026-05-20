@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar sticky collapsible="mobile" class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ route('horario') }}" wire:navigate />
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                <flux:sidebar.group :heading="__('Mi horario')" class="grid">
                    <flux:sidebar.item icon="home" :href="route('horario')" :current="request()->routeIs('horario')" wire:navigate>
                        Inicio
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="calendar-days" :href="route('horario.semana')" :current="request()->routeIs('horario.semana')" wire:navigate>
                        Horario semanal
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="calendar" :href="route('horario.base')" :current="request()->routeIs('horario.base')" wire:navigate>
                        Horario base
                    </flux:sidebar.item>

                    @if(auth()->user()->rol === 'director')
                        <flux:sidebar.item icon="pencil-square" :href="route('horario.modificaciones')" :current="request()->routeIs('horario.modificaciones')" wire:navigate>
                            Mis modificaciones
                        </flux:sidebar.item>
                    @endif

                    @if(auth()->user()->tienePermiso('ver_historial_horarios'))
                        <flux:sidebar.item icon="clock" :href="route('horario.historial')" :current="request()->routeIs('horario.historial')" wire:navigate>
                            Historial
                        </flux:sidebar.item>
                    @endif

                    <flux:sidebar.item icon="bell" :href="route('notificaciones')" :current="request()->routeIs('notificaciones')" wire:navigate>
                        Notificaciones
                    </flux:sidebar.item>
                </flux:sidebar.group>

                @if(auth()->user()->rol === 'profesor')
                    <flux:sidebar.group :heading="__('Gestión')" class="grid">
                        @if(auth()->user()->tienePermiso('crear_usuarios') || auth()->user()->tienePermiso('matricular_alumnos'))
                            <flux:sidebar.item icon="users" :href="route('gestion.usuarios')" :current="request()->routeIs('gestion.usuarios*')" wire:navigate>
                                Usuarios y matrículas
                            </flux:sidebar.item>
                        @endif

                        @if(auth()->user()->tienePermiso('crear_cursos') || auth()->user()->tienePermiso('crear_asignaturas'))
                            <flux:sidebar.item icon="academic-cap" :href="route('gestion.cursos')" :current="request()->routeIs('gestion.cursos*')" wire:navigate>
                                Cursos y asignaturas
                            </flux:sidebar.item>
                        @endif

                        @if(auth()->user()->tienePermiso('crear_aulas') || auth()->user()->tienePermiso('asignar_horario_base'))
                            <flux:sidebar.item icon="building-office" :href="route('gestion.aulas')" :current="request()->routeIs('gestion.aulas*')" wire:navigate>
                                Aulas y tramos
                            </flux:sidebar.item>
                        @endif

                        @if(auth()->user()->tienePermiso('asignar_horario_base'))
                            <flux:sidebar.item icon="table-cells" :href="route('gestion.horario-base')" :current="request()->routeIs('gestion.horario-base*')" wire:navigate>
                                Horario base
                            </flux:sidebar.item>
                        @endif

                        @if(auth()->user()->tienePermiso('modificar_horario_ajeno'))
                            <flux:sidebar.item icon="arrows-right-left" :href="route('gestion.modificaciones')" :current="request()->routeIs('gestion.modificaciones*')" wire:navigate>
                                Modificaciones
                            </flux:sidebar.item>
                        @endif

                        @if(auth()->user()->tienePermiso('crear_eventos'))
                            <flux:sidebar.item icon="megaphone" :href="route('gestion.eventos')" :current="request()->routeIs('gestion.eventos*')" wire:navigate>
                                Eventos
                            </flux:sidebar.item>
                        @endif

                        @if(auth()->user()->tienePermiso('conceder_permisos'))
                            <flux:sidebar.item icon="key" :href="route('gestion.permisos')" :current="request()->routeIs('gestion.permisos*')" wire:navigate>
                                Permisos
                            </flux:sidebar.item>
                        @endif
                    </flux:sidebar.group>
                @endif
            </flux:sidebar.nav>

            <flux:spacer />

            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
        </flux:sidebar>

        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />
            <flux:spacer />
            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />
                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <flux:avatar
                                    :name="auth()->user()->name"
                                    :initials="auth()->user()->initials()"
                                />
                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                    <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>
                    <flux:menu.separator />
                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('perfil')" icon="user" wire:navigate>
                            Perfil
                        </flux:menu.item>
                    </flux:menu.radio.group>
                    <flux:menu.separator />
                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full cursor-pointer">
                            Cerrar sesión
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>