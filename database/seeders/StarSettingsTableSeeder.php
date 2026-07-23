<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StarSettingsTableSeeder extends Seeder
{
    public function run(): void
    {
        $stars = [
            ['star_number' => 1, 'min_percentage' => 0, 'max_percentage' => 16],
            ['star_number' => 2, 'min_percentage' => 17, 'max_percentage' => 33],
            ['star_number' => 3, 'min_percentage' => 34, 'max_percentage' => 50],
            ['star_number' => 4, 'min_percentage' => 51, 'max_percentage' => 66],
            ['star_number' => 5, 'min_percentage' => 67, 'max_percentage' => 83],
            ['star_number' => 6, 'min_percentage' => 84, 'max_percentage' => 100],
        ];

        foreach ($stars as $star) {
            DB::table('star_settings')->insert($star);
        }
    }
}