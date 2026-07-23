<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // پیدا کردن نقش‌ها
        $superAdminRole = Role::where('slug', 'super_admin')->first();
        $managerRole = Role::where('slug', 'manager')->first();
        
        // کاربر سوپر ادمین با رمز 13841382
        User::create([
            'username' => 'superadmin',
            'nickname' => 'مدیرکل',
            'email' => 'superadmin@azinteb.com',
            'password' => Hash::make('13841382'),
            'is_active' => true,
            'role_id' => $superAdminRole ? $superAdminRole->id : 2,
        ]);
        
        // کاربر مدیر معمولی
        User::create([
            'username' => 'manager',
            'nickname' => 'مدیر سیستم',
            'email' => 'manager@azinteb.com',
            'password' => Hash::make('123456'),
            'is_active' => true,
            'role_id' => $managerRole ? $managerRole->id : 1,
        ]);
    }
}