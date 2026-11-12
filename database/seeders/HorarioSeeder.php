<?php

namespace Database\Seeders;

use App\Models\Espacio;
use Illuminate\Database\Seeder;

class HorarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1 = lunes, 6 = sábado
        $dias = range(1, 6);

        foreach (Espacio::all() as $espacio) {
            foreach ($dias as $dia) {
                $espacio->horarios()->updateOrCreate(
                    ['dia_semana' => $dia],
                    [
                        'hora_apertura' => '08:00:00',
                        'hora_cierre' => '18:00:00',
                    ]
                );
            }
        }
    }
}
