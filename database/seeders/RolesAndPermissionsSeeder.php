<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        
        Permission::create(['name'=> 'view tickets']);
        Permission::create(['name'=> 'close tickets']);
        Permission::create(['name' => 'manage users']);

        // Admin: كل الصلاحيات
        $adminRole = Role::create(['name'=> 'Admin']);
        $adminRole->givePermissionTo(['view tickets', 'close tickets', 'manage users']);

        // Support: يشوف ويغير الحالة بس
        $supportRole = Role::create(['name' =>'Support']);
        $supportRole->givePermissionTo(['view tickets', 'close tickets']);

        // Viewer: يشوف بس
        $viewerRole = Role::create(['name'=>'Viewer']);
        $viewerRole->givePermissionTo(['view tickets']);

        $admin = User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@gmail.com',
            'password' => Hash::make('password'),
        ]);
        $admin->assignRole('Admin');

        $support = User::create([
            'name'     => 'Support User',
            'email'    => 'support@gmail.com',
            'password' => Hash::make('password'),
        ]);
        $support->assignRole('Support');

        $viewer = User::create([
            'name'     => 'Viewer User',
            'email'    => 'viewer@gmail.com',
            'password' => Hash::make('password'),
        ]);
        $viewer->assignRole('Viewer');
    }
}

