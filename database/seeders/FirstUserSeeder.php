<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class FirstUserSeeder extends Seeder
{
    public function run(): void
    {
        $role = Role::firstOrCreate(
            ['name' => 'Super-Admin'],
            ['status' => 'active'],
        );

        $user = User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@example.com')],
            [
                'name' => env('ADMIN_NAME', 'Admin User'),
                'password' => env('ADMIN_PASSWORD', 'password123'),
                'status' => 'active',
            ],
        );

        $user->roles()->associate($role);
        $user->save();

        $role->permissions()->sync(Permission::pluck('id'));
    }
}
