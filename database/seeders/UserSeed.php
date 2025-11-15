<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Traits\HasRoles;

class UserSeed extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::create([
            'name' => 'Danny',
            'lastname' => 'Grefa',
            'cedula' => '0000000000',
            'telefono' => '0000000000',
            'email' => 'test@example.com',
            'password' => bcrypt('1q2w3e4r'),
            'estado' => 'Activo',
        ])->assignRole('Administrador', 'Usuario');
    }
}
