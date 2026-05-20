<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FranjaCurso extends Model
{
    protected $table = 'franja_curso';

    protected $fillable = [
        'franja_id',
        'curso_id',
    ];
}