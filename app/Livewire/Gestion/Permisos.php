<?php

namespace App\Livewire\Gestion;

use App\Models\Permiso;
use App\Models\PermisoUsuario;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class Permisos extends Component
{
    use WithPagination;

    public string $busqueda = '';
    public $usuarioSeleccionado = null;
    public array $permisosUsuario = [];

    public function seleccionarUsuario(int $userId): void
    {
        $usuario = User::with('permisos.permiso')->findOrFail($userId);
        $this->usuarioSeleccionado = [
            'id'       => $usuario->id,
            'nombre'   => $usuario->name . ' ' . $usuario->apellidos,
            'email'    => $usuario->email,
            'rol'      => $usuario->rol,
            'jerarquia'=> $usuario->jerarquia,
        ];

        // Construir array de permisos con su estado actual
        $gestorJerarquia = auth()->user()->jerarquia;
        $permisosActivos = $usuario->permisos->pluck('permiso.nombre')->toArray();

        $this->permisosUsuario = Permiso::all()
            ->filter(fn($p) => $p->nivel < $gestorJerarquia)
            ->filter(fn($p) => $usuario->rol === 'alumno'
                ? $p->rol_minimo === 'alumno'
                : true
            )
            ->groupBy('rol_minimo')
            ->map(fn($grupo) => $grupo->map(fn($p) => [
                'id'          => $p->id,
                'nombre'      => $p->nombre,
                'descripcion' => $p->descripcion,
                'activo'      => in_array($p->nombre, $permisosActivos),
            ])->values())
            ->toArray();

        $this->dispatch('open-modal', name: 'gestionar-permisos');
    }

    public function togglePermiso(int $permisoId): void
    {
        $gestor = auth()->user();
        $permiso = Permiso::findOrFail($permisoId);

        // Seguridad: no puede gestionar permisos de igual o mayor jerarquía
        if ($permiso->nivel >= $gestor->jerarquia) return;

        $existente = PermisoUsuario::where('user_id', $this->usuarioSeleccionado['id'])
            ->where('permiso_id', $permisoId)
            ->whereNull('contexto_tipo')
            ->first();

        if ($existente) {
            $existente->delete();
        } else {
            PermisoUsuario::create([
                'user_id'      => $this->usuarioSeleccionado['id'],
                'permiso_id'   => $permisoId,
                'concedido_por'=> $gestor->id,
                'contexto_tipo'=> null,
                'contexto_id'  => null,
            ]);
        }

        // Recargar
        $this->seleccionarUsuario($this->usuarioSeleccionado['id']);
    }

    public function updatingBusqueda(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $gestor = auth()->user();

        $usuarios = User::where('id', '!=', $gestor->id)
            ->where('jerarquia', '<', $gestor->jerarquia)
            ->where(fn($q) => $q
                ->where('name', 'like', '%' . $this->busqueda . '%')
                ->orWhere('apellidos', 'like', '%' . $this->busqueda . '%')
                ->orWhere('email', 'like', '%' . $this->busqueda . '%')
            )
            ->orderBy('apellidos')
            ->paginate(15);

        return view('livewire.gestion.permisos', [
            'usuarios' => $usuarios,
        ]);
    }
}