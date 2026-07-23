<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FactoryTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('factories')->insert([
            'name' => 'مدآذین کو – آذین طب سلامت رازی',
            'code' => 'AZIN-001',
            'address' => 'مشهد شهرک صنعتی توس دانش 2',
            'phone' => '021-12345678',
            'email' => 'info@azinteb.com',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}