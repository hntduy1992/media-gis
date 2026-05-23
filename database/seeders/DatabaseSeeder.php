<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $role = Role::create([
            'name' => 'root',
            'label' => 'Super Admin',
        ]);
        $permission = Permission::create(['name' => 'full_access', 'label' => 'Full Access']);
        $role->givePermissionTo($permission);
        $userRoot = User::create([
            'name' => 'Administrator',
            'username' => 'root',
            'password' => Hash::make('12345'),
        ]);
        $userRoot->syncRoles($role);

        Menu::create([
            'title' => 'Menu',
            'href' => 'menu.index',
            'icon' => 'mdi-content-paste',
            'permission' => 'read_menus'
        ]);
    }
}
