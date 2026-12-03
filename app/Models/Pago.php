<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    protected $fillable = [
        'monto',
        'metodo',
        'estado',
        'referencia',
        'reserva_id',
    ];

    public function reserva()
    {
        return $this->belongsTo(Reserva::class);
    }
}
