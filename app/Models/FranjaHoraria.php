<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FranjaHoraria extends Model
{
    protected $table = 'franjas_horarias';

    public function tramo()
    {
        return $this->belongsTo(TramoHorario::class);
    }

    public function asignatura()
    {
        return $this->belongsTo(Asignatura::class);
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function aula()
    {
        return $this->belongsTo(Aula::class);
    }

    public function cursos()
    {
        return $this->belongsToMany(Curso::class, 'franja_curso', 'franja_id', 'curso_id');
    }

    public function modificaciones()
    {
        return $this->hasMany(ModificacionHorario::class, 'franja_id');
    }

    public function anotaciones()
    {
        return $this->hasMany(AnotacionPersonal::class, 'franja_id');
    }
}