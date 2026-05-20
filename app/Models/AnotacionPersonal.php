<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnotacionPersonal extends Model
{
    protected $table = 'anotaciones_personales';

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function franja()
    {
        return $this->belongsTo(FranjaHoraria::class, 'franja_id');
    }

    public function logs()
    {
        return $this->hasMany(LogAnotacion::class, 'anotacion_id');
    }
}
