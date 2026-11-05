<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ubicacion extends Model
{
    public $timestamps = false;

    protected $table = 'ubicaciones';

    protected $fillable = [
        'nombre',
        'direccion',
        'ciudad',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function espacios()
    {
        return $this->hasMany(Espacio::class);
    }
}
