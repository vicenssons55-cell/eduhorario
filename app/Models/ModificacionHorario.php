<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModificacionHorario extends Model
{
    protected $table = 'modificaciones_horario';

    protected $fillable = [
        'franja_id',
        'lote_id',
        'fecha',
        'estado',
        'teacher_id',
        'asignatura_id',
        'curso_id',
        'aula_id',
        'tramo_id',
        'evento_id',
        'revertida',
        'notas',
        'created_by',
    ];

    protected $casts = [
        'fecha'     => 'date',
        'revertida' => 'boolean',
    ];

    public function franja()     { return $this->belongsTo(FranjaHoraria::class, 'franja_id'); }
    public function lote()       { return $this->belongsTo(LoteModificacion::class); }
    public function teacher()    { return $this->belongsTo(User::class, 'teacher_id'); }
    public function asignatura() { return $this->belongsTo(Asignatura::class); }
    public function curso()      { return $this->belongsTo(Curso::class); }
    public function aula()       { return $this->belongsTo(Aula::class); }
    public function tramo()      { return $this->belongsTo(TramoHorario::class); }
    public function evento()     { return $this->belongsTo(Evento::class); }
}