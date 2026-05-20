<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NivelAsignatura extends Model
{
    protected $table = 'nivel_asignatura';

    protected $fillable = [
        'nivel_id',
        'asignatura_id',
        'tipo',
        'grupo_optativa',
    ];
}