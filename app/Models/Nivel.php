<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nivel extends Model
{
    protected $table = 'niveles';

    public function cursos()
    {
        return $this->hasMany(Curso::class);
    }

    public function asignaturas()
    {
        return $this->belongsToMany(Asignatura::class, 'nivel_asignatura');
    }
}