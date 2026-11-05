<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@correo.com'],
            [
                'name' => 'Admin',
                'password' => 'admin123456',
                'rol' => 'administrador',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'cliente@correo.com'],
            [
                'name' => 'Cliente',
                'password' => 'cliente123456',
                'rol' => 'cliente',
                'email_verified_at' => now(),
            ]
        );
    }
}
