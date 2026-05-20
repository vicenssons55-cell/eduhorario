<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    protected $table = 'cursos';

    public function nivel()
    {
        return $this->belongsTo(Nivel::class);
    }

    public function tutor()
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }

    public function matriculas()
    {
        return $this->hasMany(Matricula::class);
    }

    public function franjas()
    {
        return $this->belongsToMany(FranjaHoraria::class, 'franja_curso', 'curso_id', 'franja_id');
    }
}