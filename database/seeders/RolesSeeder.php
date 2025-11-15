<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $roleadministrador = Role::create(['name' => 'Administrador']);
        $roleusuario = Role::create(['name' => 'Usuario']);

        permission::create(['name' => 'accesofull'])->syncRoles($roleadministrador);
        permission::create(['name' => 'usuario'])->syncRoles([$roleusuario, $roleadministrador]);
        
    }
}
