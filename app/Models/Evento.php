<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evento extends Model
{
    protected $table = 'eventos';

    public function tramoInicio()
    {
        return $this->belongsTo(TramoHorario::class, 'tramo_inicio_id');
    }

    public function tramoFin()
    {
        return $this->belongsTo(TramoHorario::class, 'tramo_fin_id');
    }

    public function aula()
    {
        return $this->belongsTo(Aula::class);
    }

    protected $fillable = [
        'titulo', 'descripcion', 'tipo', 'fecha',
        'tramo_inicio_id', 'tramo_fin_id', 'aula_id',
        'curso_id', 'created_by'
    ];

    public function curso()
    {
        return $this->belongsTo(Curso::class);
    }
}