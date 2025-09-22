<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $role1 = Role::create(['name' => 'Administrador']);
        $role2 = Role::create(['name' => 'Trabajador']);
        $role3 = Role::create(['name' => 'Cliente']);

        Permission::create(['name'=>'menuPrincipal'])->syncRoles([$role1,$role2]);
        Permission::create(['name'=>'menuCliente'])->syncRoles([$role1,$role3]);
        Permission::create(['name'=>'user.index'])->syncRoles([$role1]);
        Permission::create(['name'=>'user.show'])->syncRoles([$role1]);
        Permission::create(['name'=>'msn.index'])->syncRoles([$role1,$role2]);
        Permission::create(['name'=>'msn.show'])->syncRoles([$role1,$role2]);
    }
}
