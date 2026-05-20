<x-layouts::auth :title="__('Restablecer contraseña')">
    <div class="flex flex-col gap-6">
        <x-auth-header
            :title="__('Restablecer contraseña')"
            :description="__('Introduce tu nueva contraseña a continuación')"
        />

        {{-- Estado de sesión --}}
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('password.update') }}" class="flex flex-col gap-6">
            @csrf

            {{-- Token oculto --}}
            <input type="hidden" name="token" value="{{ request()->route('token') }}">

            {{-- Correo electrónico --}}
            <flux:input
                id="email"
                name="email"
                value="{{ request('email') }}"
                :label="__('Correo electrónico')"
                type="email"
                required
                autocomplete="email"
                :invalid="$errors->has('email')"
                :error="$errors->first('email')"
            />

            {{-- Nueva contraseña --}}
            <flux:input
                id="password"
                name="password"
                :label="__('Nueva contraseña')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Nueva contraseña')"
                viewable
                :invalid="$errors->has('password')"
                :error="$errors->first('password')"
            />

            {{-- Confirmar contraseña --}}
            <flux:input
                id="password_confirmation"
                name="password_confirmation"
                :label="__('Confirmar contraseña')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Repite la nueva contraseña')"
                viewable
            />

            <flux:button
                type="submit"
                variant="primary"
                class="w-full"
                id="btn-restablecer"
            >
                {{ __('Restablecer contraseña') }}
            </flux:button>
        </form>
    </div>
</x-layouts::auth>
