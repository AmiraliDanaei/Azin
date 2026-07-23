<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentsTableSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            ['name' => 'پرداخت', 'slug' => 'pardakht', 'color_code' => '#FF9900', 'parent_id' => null],
            ['name' => 'مهندسی', 'slug' => 'mohandesi', 'color_code' => '#757171', 'parent_id' => null],
            ['name' => 'برنامه ریزی', 'slug' => 'barnamerizi', 'color_code' => '#F4F410', 'parent_id' => null],
            ['name' => 'انبار', 'slug' => 'anbar', 'color_code' => '#7E36B4', 'parent_id' => null],
            ['name' => 'مدیران', 'slug' => 'modiran', 'color_code' => '#000000', 'parent_id' => null],
            ['name' => 'مالی', 'slug' => 'mali', 'color_code' => '#9CF595', 'parent_id' => null],
            ['name' => 'کنترل کیفیت', 'slug' => 'control-quality', 'color_code' => '#A6A6A6', 'parent_id' => null],
            ['name' => 'اداری', 'slug' => 'edari', 'color_code' => '#F4B084', 'parent_id' => null],
            ['name' => 'تولید', 'slug' => 'tolid', 'color_code' => '#8DB4E2', 'parent_id' => null],
            ['name' => 'آندایز', 'slug' => 'andaiz', 'color_code' => '#D0CECE', 'parent_id' => null],
            ['name' => 'بازرگانی', 'slug' => 'bazargani', 'color_code' => '#389BB2', 'parent_id' => null],
            ['name' => 'نت', 'slug' => 'nat', 'color_code' => '#FF1D1D', 'parent_id' => null],
            ['name' => 'پلیسه گیری', 'slug' => 'poliseh-giri', 'color_code' => '#FFB9FF', 'parent_id' => null],
            ['name' => 'روابط عمومی', 'slug' => 'roabt-omomi', 'color_code' => '#8A0000', 'parent_id' => null],
        ];

        foreach ($departments as $dept) {
            DB::table('departments')->updateOrInsert(
                ['slug' => $dept['slug']],
                $dept
            );
        }
    }
}