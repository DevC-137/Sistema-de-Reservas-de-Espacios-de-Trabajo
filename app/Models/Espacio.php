<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Espacio extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'descripcion',
        'capacidad',
        'precio_hora',
        'precio_dia',
        'imagen',
        'estado',
        'ubicacion_id',
        'tipo_espacio_id',
    ];

    public function ubicacion()
    {
        return $this->belongsTo(Ubicacion::class);
    }

    public function tipoEspacio()
    {
        return $this->belongsTo(TipoEspacio::class);
    }

    public function horarios()
    {
        return $this->hasMany(Horario::class);
    }

    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }

    public function servicios()
    {
        return $this->belongsToMany(Servicio::class, 'espacio_servicio');
    }

    public function getImagenUrlAttribute()
    {
        return file_exists(storage_path('app/public/'.$this->imagen))
            ? asset('storage/'.$this->imagen)
            : null;
    }
}
