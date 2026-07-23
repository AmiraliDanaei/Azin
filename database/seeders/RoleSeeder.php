<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'مدیر', 'slug' => 'manager', 'display_name' => 'مدیر سیستم'],
            ['name' => 'مدیرکل', 'slug' => 'super_admin', 'display_name' => 'مدیرکل'],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['slug' => $role['slug']],
                ['name' => $role['name'], 'display_name' => $role['display_name']]
            );
        }
    }
}