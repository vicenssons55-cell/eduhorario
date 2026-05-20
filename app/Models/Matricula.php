<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matricula extends Model
{
    protected $table = 'matriculas';

    protected $fillable = ['user_id', 'asignatura_id', 'curso_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function asignatura()
    {
        return $this->belongsTo(Asignatura::class);
    }

    public function curso()
    {
        return $this->belongsTo(Curso::class);
    }
}