<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermisoUsuario extends Model
{
    protected $table = 'permiso_usuario';

    public function permiso()
    {
        return $this->belongsTo(Permiso::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
