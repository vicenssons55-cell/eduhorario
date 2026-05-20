<x-layouts::auth :title="__('Iniciar sesión')">
    <div class="flex flex-col gap-6">
        <x-auth-header
            :title="__('Bienvenido a EduHorario')"
            :description="__('Introduce tus credenciales para acceder al sistema')"
        />

        {{-- Estado de la sesión (p.ej. "Se ha cerrado tu sesión") --}}
        <x-auth-session-status class="text-center" :status="session('status')" />

        {{-- Aviso especial: cuenta desactivada o límite de sesiones --}}
        @if ($errors->has('cuenta'))
            <div class="rounded-lg border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-800 dark:border-amber-700/50 dark:bg-amber-900/20 dark:text-amber-300" role="alert">
                <div class="flex items-start gap-2">
                    <svg class="mt-0.5 size-4 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ $errors->first('cuenta') }}</span>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-6">
            @csrf

            {{-- Correo electrónico --}}
            <flux:input
                id="email"
                name="email"
                :label="__('Correo electrónico')"
                :value="old('email')"
                type="email"
                required
                autofocus
                autocomplete="email"
                placeholder="correo@ejemplo.com"
                :invalid="$errors->has('email')"
                :error="$errors->first('email')"
            />

            {{-- Contraseña --}}
            <div class="relative">
                <flux:input
                    id="password"
                    name="password"
                    :label="__('Contraseña')"
                    type="password"
                    required
                    autocomplete="current-password"
                    :placeholder="__('Contraseña')"
                    viewable
                />

                @if (Route::has('password.request'))
                    <flux:link
                        class="absolute top-0 text-sm end-0"
                        :href="route('password.request')"
                        wire:navigate
                    >
                        {{ __('¿Olvidaste tu contraseña?') }}
                    </flux:link>
                @endif
            </div>

            {{-- Recordarme --}}
            <flux:checkbox
                name="remember"
                :label="__('Mantener sesión iniciada')"
                :checked="old('remember')"
            />

            <flux:button
                variant="primary"
                type="submit"
                class="w-full"
                id="btn-login"
            >
                {{ __('Iniciar sesión') }}
            </flux:button>
        </form>
    </div>
</x-layouts::auth>
