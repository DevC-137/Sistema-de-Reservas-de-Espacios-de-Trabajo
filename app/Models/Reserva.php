<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'inicio',
        'fin',
        'total',
        'estado',
        'vence_en',
        'user_id',
        'espacio_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function espacio()
    {
        return $this->belongsTo(Espacio::class);
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class);
    }
}
