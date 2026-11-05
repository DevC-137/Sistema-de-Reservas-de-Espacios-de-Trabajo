<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Horario extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'dia_semana',
        'hora_apertura',
        'hora_cierre',
        'espacio_id',
    ];

    public function espacio()
    {
        return $this->belongsTo(Espacio::class);
    }
}
