<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            LevelsTableSeeder::class,
            DepartmentsTableSeeder::class,
            StarSettingsTableSeeder::class,
            FactoryTableSeeder::class,
            PositionsSeeder::class,
            TrainingsSeeder::class,
            UserSeeder::class,
        ]);
    }
}