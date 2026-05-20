<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Permiso;
use App\Models\PermisoUsuario;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Crear usuario administrador
        $admin = User::updateOrCreate(
            ['email' => 'admin@eduhorario.com'],
            [
                'name'           => 'Administrador',
                'apellidos'      => 'del Sistema',
                'password'       => Hash::make('Admin1234!'),
                'rol'            => 'profesor',
                'jerarquia'      => 255,
                'activo'         => true,
            ]
        );

        // Asignarle todos los permisos existentes
        $permisos = Permiso::all();

        foreach ($permisos as $permiso) {
            PermisoUsuario::updateOrCreate(
                [
                    'user_id'    => $admin->id,
                    'permiso_id' => $permiso->id,
                ],
                [
                    'concedido_por' => $admin->id,
                    'contexto_tipo' => null,
                    'contexto_id'   => null,
                ]
            );
        }
    }
}
