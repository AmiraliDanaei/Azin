<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Training;

class TrainingsSeeder extends Seeder
{
    public function run(): void
    {
        $trainings = [
            ['title' => 'آموزش بدو استخدام', 'code' => 'TR-001', 'duration_hours' => 4, 'pass_score' => 60],
            ['title' => 'آشنایی نظام آراستگی 5S', 'code' => 'TR-002', 'duration_hours' => 8, 'pass_score' => 60],
            ['title' => 'HSE', 'code' => 'TR-003', 'duration_hours' => 16, 'pass_score' => 60],
            ['title' => 'KSS', 'code' => 'TR-004', 'duration_hours' => 8, 'pass_score' => 60],
            ['title' => 'بهبود مستمر', 'code' => 'TR-005', 'duration_hours' => 12, 'pass_score' => 60],
            ['title' => 'روشهای حل مسئله', 'code' => 'TR-006', 'duration_hours' => 12, 'pass_score' => 60],
            ['title' => 'شناخت محصولات و عملکرد آنها', 'code' => 'TR-007', 'duration_hours' => 8, 'pass_score' => 60],
            ['title' => 'عیوب مرتبط با هر op', 'code' => 'TR-008', 'duration_hours' => 8, 'pass_score' => 60],
            ['title' => 'اکسل پیشرفته', 'code' => 'TR-009', 'duration_hours' => 20, 'pass_score' => 60],
            ['title' => 'ممیزی داخلی سیستم مدیریت کیفیت', 'code' => 'TR-010', 'duration_hours' => 16, 'pass_score' => 60],
            ['title' => 'ممیزی فرآیند', 'code' => 'TR-011', 'duration_hours' => 12, 'pass_score' => 60],
            ['title' => 'پاور میل', 'code' => 'TR-012', 'duration_hours' => 24, 'pass_score' => 60],
            ['title' => 'ابزار و تجهیزات پلیسه گیری', 'code' => 'TR-013', 'duration_hours' => 8, 'pass_score' => 60],
            ['title' => 'ابزار و تجهیزات پرداخت', 'code' => 'TR-014', 'duration_hours' => 8, 'pass_score' => 60],
            ['title' => 'ابزار و تجهیزات آنادایز', 'code' => 'TR-015', 'duration_hours' => 8, 'pass_score' => 60],
            ['title' => 'ابزار و تجهیزات وایرکات', 'code' => 'TR-016', 'duration_hours' => 8, 'pass_score' => 60],
            ['title' => 'ابزار شناسی ماشینکاری', 'code' => 'TR-017', 'duration_hours' => 16, 'pass_score' => 60],
            ['title' => 'اصول ماشینکاری و تراش', 'code' => 'TR-018', 'duration_hours' => 20, 'pass_score' => 60],
            ['title' => 'برنامه نویسی CNC', 'code' => 'TR-019', 'duration_hours' => 30, 'pass_score' => 60],
            ['title' => 'طرح ریزی پیشرفته محصول APQP', 'code' => 'TR-020', 'duration_hours' => 16, 'pass_score' => 60],
            ['title' => 'FMEA', 'code' => 'TR-021', 'duration_hours' => 16, 'pass_score' => 60],
            ['title' => 'هزینه های کیفیت COQ', 'code' => 'TR-022', 'duration_hours' => 12, 'pass_score' => 60],
            ['title' => 'مدیریت کیفیت جامع TQM', 'code' => 'TR-023', 'duration_hours' => 16, 'pass_score' => 60],
            ['title' => 'خطا ناپذیرسازی', 'code' => 'TR-024', 'duration_hours' => 8, 'pass_score' => 60],
            ['title' => 'کنترل آماری فرآیند SPC', 'code' => 'TR-025', 'duration_hours' => 20, 'pass_score' => 60],
            ['title' => 'تحلیل سیستم اندازه گیری MSA', 'code' => 'TR-026', 'duration_hours' => 16, 'pass_score' => 60],
            ['title' => 'مدیریت منابع انسانی', 'code' => 'TR-027', 'duration_hours' => 12, 'pass_score' => 60],
            ['title' => 'آشنایی با قانون کار و تامین اجتماعی', 'code' => 'TR-028', 'duration_hours' => 8, 'pass_score' => 60],
            ['title' => 'مدیریت کارگزینی تشریفات و خدمات پذیرائی', 'code' => 'TR-029', 'duration_hours' => 8, 'pass_score' => 60],
            ['title' => 'مدیریت مالی و حسابداری صنعتی', 'code' => 'TR-030', 'duration_hours' => 20, 'pass_score' => 60],
            ['title' => 'آشنایی با قوانین و مقررات امور اقتصادی و دارایی', 'code' => 'TR-031', 'duration_hours' => 8, 'pass_score' => 60],
            ['title' => 'طراحی آزمایشات DOE', 'code' => 'TR-032', 'duration_hours' => 16, 'pass_score' => 60],
            ['title' => 'کنترل پروژه MSP', 'code' => 'TR-033', 'duration_hours' => 20, 'pass_score' => 60],
            ['title' => 'نرم افزارهای مهندسی', 'code' => 'TR-034', 'duration_hours' => 30, 'pass_score' => 60],
            ['title' => 'اصول طراحی گیج و قالب ها', 'code' => 'TR-035', 'duration_hours' => 16, 'pass_score' => 60],
            ['title' => 'تلرانس های هندسی', 'code' => 'TR-036', 'duration_hours' => 12, 'pass_score' => 60],
            ['title' => 'نقشه خوانی', 'code' => 'TR-037', 'duration_hours' => 16, 'pass_score' => 60],
            ['title' => 'انگیزش کارکنان', 'code' => 'TR-038', 'duration_hours' => 8, 'pass_score' => 60],
            ['title' => 'اصول سرپرستی', 'code' => 'TR-039', 'duration_hours' => 12, 'pass_score' => 60],
            ['title' => 'اصول مدیریت', 'code' => 'TR-040', 'duration_hours' => 12, 'pass_score' => 60],
            ['title' => 'روانشناسی صنعتی', 'code' => 'TR-041', 'duration_hours' => 8, 'pass_score' => 60],
            ['title' => 'فنون و روشهای کالیبراسیون', 'code' => 'TR-042', 'duration_hours' => 16, 'pass_score' => 60],
            ['title' => 'سیستمهای انبارداری و انبارگردانی', 'code' => 'TR-043', 'duration_hours' => 12, 'pass_score' => 60],
            ['title' => 'نگهداری و تعمیرات سیستم های هیدرولیک', 'code' => 'TR-044', 'duration_hours' => 16, 'pass_score' => 60],
            ['title' => 'سیستم نگهداری و تعمیرات بهره ور و فراگیر TPM', 'code' => 'TR-045', 'duration_hours' => 16, 'pass_score' => 60],
            ['title' => 'PLC', 'code' => 'TR-046', 'duration_hours' => 24, 'pass_score' => 60],
            ['title' => 'نگهداری و تعمیرات سیستم های پنوماتیک', 'code' => 'TR-047', 'duration_hours' => 12, 'pass_score' => 60],
            ['title' => 'ثبت رایبد', 'code' => 'TR-048', 'duration_hours' => 4, 'pass_score' => 60],
            ['title' => 'کار با تجهیزات اندازه گیری', 'code' => 'TR-049', 'duration_hours' => 12, 'pass_score' => 60],
            ['title' => 'کار با دستگاه VMM', 'code' => 'TR-050', 'duration_hours' => 8, 'pass_score' => 60],
            ['title' => 'کنترل کیفیت عمومی/ مبانی کیفیت', 'code' => 'TR-051', 'duration_hours' => 12, 'pass_score' => 60],
            ['title' => 'آشنایی با وسایل اندازه گیری و تجهیزات کنترلی', 'code' => 'TR-052', 'duration_hours' => 8, 'pass_score' => 60],
            ['title' => 'آشنایی با محصولات تولیدی شرکت', 'code' => 'TR-053', 'duration_hours' => 8, 'pass_score' => 60],
            ['title' => 'مدیریت ریسک', 'code' => 'TR-054', 'duration_hours' => 12, 'pass_score' => 60],
            ['title' => 'مدیریت دانش', 'code' => 'TR-055', 'duration_hours' => 12, 'pass_score' => 60],
            ['title' => 'تولید ناب', 'code' => 'TR-056', 'duration_hours' => 16, 'pass_score' => 60],
            ['title' => 'تجهیز و نگهداری در پلیسه گیری و عیوب مرتبط', 'code' => 'TR-057', 'duration_hours' => 8, 'pass_score' => 60],
            ['title' => 'تجهیز و نگهداری در پرداختکاری و عیوب مرتبط', 'code' => 'TR-058', 'duration_hours' => 8, 'pass_score' => 60],
            ['title' => 'تجهیز و نگهداری در آنادایز و عیوب مرتبط', 'code' => 'TR-059', 'duration_hours' => 8, 'pass_score' => 60],
            ['title' => 'روش ها و نکات مهم در تولید با تورنوس', 'code' => 'TR-060', 'duration_hours' => 12, 'pass_score' => 60],
            ['title' => 'برنامه نویسی در تورنوس', 'code' => 'TR-061', 'duration_hours' => 20, 'pass_score' => 60],
            ['title' => 'مدیریت استراتژیک', 'code' => 'TR-062', 'duration_hours' => 16, 'pass_score' => 60],
            ['title' => 'OKR', 'code' => 'TR-063', 'duration_hours' => 8, 'pass_score' => 60],
            ['title' => 'اصول بازاریابی فروش', 'code' => 'TR-064', 'duration_hours' => 12, 'pass_score' => 60],
            ['title' => 'روانشناسی فروش و ارتباط موثر', 'code' => 'TR-065', 'duration_hours' => 8, 'pass_score' => 60],
            ['title' => 'مذاکره پیشرفته و مدیریت اعتراضات در فروش', 'code' => 'TR-066', 'duration_hours' => 12, 'pass_score' => 60],
            ['title' => 'CRM و پیگیریهای پس از فروش', 'code' => 'TR-067', 'duration_hours' => 8, 'pass_score' => 60],
            ['title' => 'بهداشت فردی و انضباط کاری', 'code' => 'TR-068', 'duration_hours' => 4, 'pass_score' => 60],
            ['title' => 'اصول ایمنی کار با مواد شوینده', 'code' => 'TR-069', 'duration_hours' => 4, 'pass_score' => 60],
            ['title' => 'رفتار حرفه ای و ارتباط با کارکنان و مدیران', 'code' => 'TR-070', 'duration_hours' => 8, 'pass_score' => 60],
            ['title' => 'اصول انبارداری و نظم انبار', 'code' => 'TR-071', 'duration_hours' => 8, 'pass_score' => 60],
            ['title' => 'کنترل موجودی و نسخه های استاندارد انبار', 'code' => 'TR-072', 'duration_hours' => 12, 'pass_score' => 60],
            ['title' => 'سند نویسی و گزارش دهی', 'code' => 'TR-073', 'duration_hours' => 8, 'pass_score' => 60],
            ['title' => 'مدیریت انبار', 'code' => 'TR-074', 'duration_hours' => 12, 'pass_score' => 60],
            ['title' => 'برنامه ریزی و تامین و کنترل سطح موجودی', 'code' => 'TR-075', 'duration_hours' => 12, 'pass_score' => 60],
            ['title' => 'مدیریت انبارگردانی', 'code' => 'TR-076', 'duration_hours' => 8, 'pass_score' => 60],
            ['title' => 'تفکیک هزینه ها', 'code' => 'TR-077', 'duration_hours' => 8, 'pass_score' => 60],
            ['title' => 'کنترل پیمانکاری و گلوگاه', 'code' => 'TR-078', 'duration_hours' => 8, 'pass_score' => 60],
            ['title' => 'قیمت تمام شده', 'code' => 'TR-079', 'duration_hours' => 12, 'pass_score' => 60],
            ['title' => 'تعمیرات بورد', 'code' => 'TR-080', 'duration_hours' => 20, 'pass_score' => 60],
            ['title' => 'برق صنعتی', 'code' => 'TR-081', 'duration_hours' => 24, 'pass_score' => 60],
            ['title' => 'اصول برنامه ریزی و کنترل تولید( PPC )', 'code' => 'TR-082', 'duration_hours' => 16, 'pass_score' => 60],
            ['title' => 'زمان سنجی و ظرفیت سنجی خطوط تولید', 'code' => 'TR-083', 'duration_hours' => 12, 'pass_score' => 60],
            ['title' => 'اصول MPS و MRP', 'code' => 'TR-084', 'duration_hours' => 16, 'pass_score' => 60],
            ['title' => 'آموزش پیش بینی تقاضا', 'code' => 'TR-085', 'duration_hours' => 12, 'pass_score' => 60],
            ['title' => 'کار با ERP', 'code' => 'TR-086', 'duration_hours' => 20, 'pass_score' => 60],
            ['title' => 'تحلیل داده ها و تصمیم گیری', 'code' => 'TR-087', 'duration_hours' => 16, 'pass_score' => 60],
            ['title' => 'ماشینکاری پیشرفته', 'code' => 'TR-088', 'duration_hours' => 24, 'pass_score' => 60],
            ['title' => 'تکنیک های سطح سازی پیشرفته', 'code' => 'TR-089', 'duration_hours' => 20, 'pass_score' => 60],
            ['title' => 'فرایندهای تولید افزودنی ( پرینت سه بعدی )', 'code' => 'TR-090', 'duration_hours' => 16, 'pass_score' => 60],
            ['title' => 'آشنایی با استانداردهای ASTM', 'code' => 'TR-091', 'duration_hours' => 12, 'pass_score' => 60],
        ];

        foreach ($trainings as $training) {
            Training::updateOrCreate(
                ['code' => $training['code']],
                [
                    'title' => $training['title'],
                    'duration_hours' => $training['duration_hours'],
                    'pass_score' => $training['pass_score'],
                    'is_active' => true,
                ]
            );
        }

        $this->command->info('✅ ' . count($trainings) . ' آموزش با موفقیت وارد شد.');
    }
}