<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PreferenciasNotificacion extends Model
{
    protected $table = 'preferencias_notificacion';

    protected $fillable = [
        'user_id',
        'antelacion_dias',
        'notificar_email',
        'notificar_app',
    ];
}