<?php

namespace Database\Seeders;

use App\Models\Espacio;
use App\Models\Servicio;
use App\Models\TipoEspacio;
use App\Models\Ubicacion;
use App\Models\User;
use Illuminate\Database\Seeder;

class EspacioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@correo.com')->firstOrFail();

        $sedeNorte = Ubicacion::updateOrCreate(
            ['nombre' => 'Sede Norte', 'user_id' => $admin->id],
            ['direccion' => 'Av. Alfredo Mendiola 3698, Los Olivos', 'ciudad' => 'Lima']
        );

        $sedeCentro = Ubicacion::updateOrCreate(
            ['nombre' => 'Sede Centro', 'user_id' => $admin->id],
            ['direccion' => 'Jr. Dos de Mayo 850', 'ciudad' => 'Huánuco']
        );

        $oficinaPrivada = TipoEspacio::firstOrCreate(['nombre' => 'Oficina privada']);
        $salaReuniones = TipoEspacio::firstOrCreate(['nombre' => 'Sala de reuniones']);
        $coworking = TipoEspacio::firstOrCreate(['nombre' => 'Coworking']);

        $espacios = [
            [
                'nombre' => 'Oficina privada Norte',
                'descripcion' => 'Oficina luminosa con escritorio doble y vista a la ciudad.',
                'capacidad' => 4,
                'precio_hora' => 50,
                'precio_dia' => 350,
                'imagen' => 'espacios/oficina-norte.png',
                'estado' => 'publicado',
                'ubicacion_id' => $sedeNorte->id,
                'tipo_espacio_id' => $oficinaPrivada->id,
            ],
            [
                'nombre' => 'Sala de juntas Centro',
                'descripcion' => 'Sala equipada con pantalla, videollamada y pizarra.',
                'capacidad' => 10,
                'precio_hora' => 40,
                'precio_dia' => 300,
                'imagen' => 'espacios/sala-juntas.png',
                'estado' => 'publicado',
                'ubicacion_id' => $sedeCentro->id,
                'tipo_espacio_id' => $salaReuniones->id,
            ],
            [
                'nombre' => 'Escritorio flexible Chapinero',
                'descripcion' => 'Puesto de coworking con internet de alta velocidad y café.',
                'capacidad' => 1,
                'precio_hora' => 30,
                'precio_dia' => 250,
                'imagen' => 'espacios/escritorio-flexible.png',
                'estado' => 'publicado',
                'ubicacion_id' => $sedeNorte->id,
                'tipo_espacio_id' => $coworking->id,
            ],
        ];

        foreach ($espacios as $espacio) {
            $modelo = Espacio::updateOrCreate(['nombre' => $espacio['nombre']], $espacio);
            $modelo->servicios()->sync(Servicio::pluck('id'));
        }
    }
}
