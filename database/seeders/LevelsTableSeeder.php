<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LevelsTableSeeder extends Seeder
{
    public function run(): void
    {
        $levels = [
            ['title' => 'مبتدی', 'level_number' => 1, 'color_code' => '#FFD700', 'description' => '1 ستاره'],
            ['title' => 'پایه', 'level_number' => 2, 'color_code' => '#FF8C00', 'description' => '2 ستاره'],
            ['title' => 'متوسط', 'level_number' => 3, 'color_code' => '#32CD32', 'description' => '3 ستاره'],
            ['title' => 'کاردان', 'level_number' => 4, 'color_code' => '#2196F3', 'description' => '4 ستاره'],
            ['title' => 'حرفه‌ای', 'level_number' => 5, 'color_code' => '#8B4513', 'description' => '5 ستاره'],
            ['title' => 'متخصص', 'level_number' => 6, 'color_code' => '#000000', 'description' => '6 ستاره'],
        ];

        foreach ($levels as $level) {
            DB::table('levels')->updateOrInsert(
                ['level_number' => $level['level_number']],
                $level
            );
        }
    }
}