<x-layouts::auth :title="__('Recuperar contraseña')">
    <div class="flex flex-col gap-6">
        <x-auth-header
            :title="__('¿Olvidaste tu contraseña?')"
            :description="__('Escribe tu correo electrónico y te enviaremos un enlace para restablecerla')"
        />

        {{-- Confirmación de envío --}}
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-6">
            @csrf

            {{-- Correo electrónico --}}
            <flux:input
                id="email"
                name="email"
                :label="__('Correo electrónico')"
                type="email"
                required
                autofocus
                autocomplete="email"
                placeholder="correo@ejemplo.com"
                :invalid="$errors->has('email')"
                :error="$errors->first('email')"
            />

            <flux:button
                variant="primary"
                type="submit"
                class="w-full"
                id="btn-enviar-enlace"
            >
                {{ __('Enviar enlace de recuperación') }}
            </flux:button>
        </form>

        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-400">
            <span>{{ __('O vuelve a') }}</span>
            <flux:link :href="route('login')" wire:navigate>
                {{ __('iniciar sesión') }}
            </flux:link>
        </div>
    </div>
</x-layouts::auth>
