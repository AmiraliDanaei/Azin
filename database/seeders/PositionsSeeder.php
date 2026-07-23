<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Position;

class PositionsSeeder extends Seeder
{
    public function run(): void
    {
        $positions = [
            ['title' => 'مدیر کارخانه', 'code' => 'POS-001', 'is_active' => true],
            ['title' => 'اپراتور آنادایز', 'code' => 'POS-002', 'is_active' => true],
            ['title' => 'نماینده مدیریت', 'code' => 'POS-003', 'is_active' => true],
            ['title' => 'مدیر تامین', 'code' => 'POS-004', 'is_active' => true],
            ['title' => 'مدیر برنامه ریزی', 'code' => 'POS-005', 'is_active' => true],
            ['title' => 'مدیر مهندسی', 'code' => 'POS-006', 'is_active' => true],
            ['title' => 'مدیر تضمین کیفیت', 'code' => 'POS-007', 'is_active' => true],
            ['title' => 'کارشناس HSE', 'code' => 'POS-008', 'is_active' => true],
            ['title' => 'مدیر تحقیق و توسعه', 'code' => 'POS-009', 'is_active' => true],
            ['title' => 'مدیر کنترل کیفیت', 'code' => 'POS-010', 'is_active' => true],
            ['title' => 'سرپرست کنترل کیفیت', 'code' => 'POS-011', 'is_active' => true],
            ['title' => 'مدیر انبار', 'code' => 'POS-012', 'is_active' => true],
            ['title' => 'مدیر تولید', 'code' => 'POS-013', 'is_active' => true],
            ['title' => 'سرپرست فرز CNC', 'code' => 'POS-014', 'is_active' => true],
            ['title' => 'حسابدار صنعتی', 'code' => 'POS-015', 'is_active' => true],
            ['title' => 'مسئول فنی', 'code' => 'POS-016', 'is_active' => true],
            ['title' => 'سرپرست آنادایز', 'code' => 'POS-017', 'is_active' => true],
            ['title' => 'مدیر نت', 'code' => 'POS-018', 'is_active' => true],
            ['title' => 'سرپرست نت', 'code' => 'POS-019', 'is_active' => true],
            ['title' => 'تکنسین تعمیرات', 'code' => 'POS-020', 'is_active' => true],
            ['title' => 'مسئول انبار', 'code' => 'POS-021', 'is_active' => true],
            ['title' => 'تکنسین برق', 'code' => 'POS-022', 'is_active' => true],
            ['title' => 'مدیر فروش بازرگانی', 'code' => 'POS-023', 'is_active' => true],
            ['title' => 'کارشناس فروش', 'code' => 'POS-024', 'is_active' => true],
            ['title' => 'بازاریاب', 'code' => 'POS-025', 'is_active' => true],
            ['title' => 'مسئول تدارکات', 'code' => 'POS-026', 'is_active' => true],
            ['title' => 'اپراتور وایرکات', 'code' => 'POS-027', 'is_active' => true],
            ['title' => 'سرپرست اداری', 'code' => 'POS-028', 'is_active' => true],
            ['title' => 'کارشناس اداری', 'code' => 'POS-029', 'is_active' => true],
            ['title' => 'خدمات', 'code' => 'POS-030', 'is_active' => true],
            ['title' => 'بازرس خط', 'code' => 'POS-031', 'is_active' => true],
            ['title' => 'کنترل کیفیت نهایی', 'code' => 'POS-032', 'is_active' => true],
            ['title' => 'سرپرست پرداخت', 'code' => 'POS-033', 'is_active' => true],
            ['title' => 'اپراتور فرز CNC', 'code' => 'POS-034', 'is_active' => true],
            ['title' => 'بسته بندی و ارسال', 'code' => 'POS-035', 'is_active' => true],
            ['title' => 'کارشناس برنامه ریزی', 'code' => 'POS-036', 'is_active' => true],
            ['title' => 'اپراتور پرداخت', 'code' => 'POS-037', 'is_active' => true],
            ['title' => 'کارشناس مهندسی', 'code' => 'POS-038', 'is_active' => true],
            ['title' => 'کارشناس R&D', 'code' => 'POS-039', 'is_active' => true],
            ['title' => 'مسئول کالیبراسیون', 'code' => 'POS-040', 'is_active' => true],
            ['title' => 'دبیر پیشنهادات', 'code' => 'POS-041', 'is_active' => true],
            ['title' => 'اپراتور پلیسه', 'code' => 'POS-042', 'is_active' => true],
            ['title' => 'مدیر آموزش', 'code' => 'POS-043', 'is_active' => true],
            ['title' => 'کارشناس آموزش', 'code' => 'POS-044', 'is_active' => true],
            ['title' => 'سرپرست وایرکات', 'code' => 'POS-045', 'is_active' => true],
            ['title' => 'سرپرست تورنوس', 'code' => 'POS-046', 'is_active' => true],
            ['title' => 'اپراتور تورنوس', 'code' => 'POS-047', 'is_active' => true],
            ['title' => 'سرپرست پلیسه', 'code' => 'POS-048', 'is_active' => true],
            ['title' => 'روابط عمومی', 'code' => 'POS-049', 'is_active' => true],
        ];

        foreach ($positions as $position) {
            Position::updateOrCreate(
                ['code' => $position['code']],
                ['title' => $position['title'], 'is_active' => $position['is_active']]
            );
        }

        $this->command->info('✅ 49 سمت با موفقیت وارد شد.');
    }
}