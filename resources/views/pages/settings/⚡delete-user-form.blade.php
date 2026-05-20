<?php

use Livewire\Component;

new class extends Component {}; ?>

<section class="mt-10 space-y-6">
    <div class="relative mb-5">
        <flux:heading>{{ __('Delete account') }}</flux:heading>
        <flux:subheading>{{ __('Delete your account and all of its resources') }}</flux:subheading>
    </div>

    <flux:tooltip content="La eliminación de cuentas la gestiona el administrador">
        <flux:button variant="danger" disabled>
            {{ __('Delete account') }}
        </flux:button>
    </flux:tooltip>
</section>