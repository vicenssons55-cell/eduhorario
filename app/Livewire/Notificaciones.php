<?php

namespace App\Livewire;

use App\Models\PreferenciasNotificacion;
use Illuminate\Notifications\DatabaseNotification;
use Livewire\Component;

class Notificaciones extends Component
{
    public int $antelacionDias = 1;
    public bool $mostrandoPreferencias = false;

    public function mount(): void
    {
        $prefs = auth()->user()->preferenciasNotificacion;
        $this->antelacionDias = $prefs?->antelacion_dias ?? 1;
    }

    public function guardarPreferencias(): void
    {
        PreferenciasNotificacion::updateOrCreate(
            ['user_id' => auth()->id()],
            ['antelacion_dias' => $this->antelacionDias]
        );

        $this->mostrandoPreferencias = false;
    }

    public function marcarLeida(string $id): void
    {
        auth()->user()->notifications()->findOrFail($id)->markAsRead();
    }

    public function marcarTodasLeidas(): void
    {
        auth()->user()->unreadNotifications->markAsRead();
    }

    public function render()
    {
        $notificaciones = auth()->user()->notifications()->paginate(20);

        return view('livewire.notificaciones', [
            'notificaciones' => $notificaciones,
        ]);
    }
}