<?php

namespace Database\Seeders;

use App\Models\Servicio;
use Illuminate\Database\Seeder;

class ServicioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $servicios = [
            'WiFi de alta velocidad',
            'Proyector',
            'Café ilimitado',
            'Aire acondicionado',
            'Pizarra',
        ];

        foreach ($servicios as $nombre) {
            Servicio::firstOrCreate(['nombre' => $nombre]);
        }
    }
}
