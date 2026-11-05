<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoEspacio extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'nombre',
    ];

    public function espacios()
    {
        return $this->hasMany(Espacio::class);
    }
}
