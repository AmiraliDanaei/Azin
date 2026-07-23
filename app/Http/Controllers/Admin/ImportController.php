<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Factory;
use App\Models\Department;
use App\Models\Position;
use App\Models\Level;
use Illuminate\Http\Request;
use Morilog\Jalali\Jalalian;

class ImportController extends Controller
{
    public function showForm()
    {
        return view('admin.import.form');
    }
    
    public function downloadTemplate()
    {
        // هدرهای 7 ستونی
        $headers = [
            'نام', 'نام خانوادگی', 'کد پرسنلی', 'کارخانه', 'بخش', 'سمت', 'تاریخ ورود'
        ];
        
        $content = "\xEF\xBB\xBF";
        $content .= implode(',', $headers) . "\n";
        
        $sampleRow = [
            'محمد', 'پردلی', '250', 'آذین طب سلامت رازی', 'تولید', 'تراشکار', '1399/10/25'
        ];
        $content .= implode(',', $sampleRow) . "\n";
        
        return response($content, 200)
            ->header('Content-Type', 'text/csv; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="employees-template.csv"');
    }
    
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,xlsx,xls,txt',
        ]);
        
        $file = $request->file('file');
        $handle = fopen($file->getPathname(), 'r');
        
        // خواندن هدرها (ردیف اول - نادیده گرفته می‌شود)
        $headers = fgetcsv($handle);
        
        $imported = 0;
        $errors = [];
        $rowNumber = 1;
        
        $defaultLevel = Level::first();
        $defaultFactory = Factory::first();
        
        while (($row = fgetcsv($handle)) !== false) {
            $rowNumber++;
            
            // بررسی تعداد ستون‌ها (حداقل 7 ستون)
            if (count($row) < 7) {
                $errors[] = "❌ ردیف {$rowNumber}: تعداد ستون‌ها کم است (" . count($row) . " ستون، نیاز 7 ستون)";
                continue;
            }
            
            // گرفتن مقادیر از 7 ستون
            $firstName = trim($row[0] ?? '');
            $lastName = trim($row[1] ?? '');
            $personnelCode = trim($row[2] ?? '');
            $factoryName = trim($row[3] ?? '');
            $departmentName = trim($row[4] ?? '');
            $positionName = trim($row[5] ?? '');
            $joinDateStr = trim($row[6] ?? '');
            
            // اعتبارسنجی فیلدهای اجباری
            $hasError = false;
            
            if (empty($firstName)) {
                $errors[] = "❌ ردیف {$rowNumber}: نام اجباری است";
                $hasError = true;
            }
            if (empty($lastName)) {
                $errors[] = "❌ ردیف {$rowNumber}: نام خانوادگی اجباری است";
                $hasError = true;
            }
            if (empty($personnelCode)) {
                $errors[] = "❌ ردیف {$rowNumber}: کد پرسنلی اجباری است";
                $hasError = true;
            }
            if (empty($factoryName)) {
                $errors[] = "❌ ردیف {$rowNumber}: کارخانه اجباری است";
                $hasError = true;
            }
            if (empty($departmentName)) {
                $errors[] = "❌ ردیف {$rowNumber}: بخش اجباری است";
                $hasError = true;
            }
            if (empty($positionName)) {
                $errors[] = "❌ ردیف {$rowNumber}: سمت اجباری است";
                $hasError = true;
            }
            if (empty($joinDateStr)) {
                $errors[] = "❌ ردیف {$rowNumber}: تاریخ ورود اجباری است";
                $hasError = true;
            }
            
            if ($hasError) {
                continue;
            }
            
            // بررسی تکراری نبودن کد پرسنلی
            if (Employee::where('personnel_code', $personnelCode)->exists()) {
                $errors[] = "❌ ردیف {$rowNumber}: کد پرسنلی '{$personnelCode}' تکراری است";
                continue;
            }
            
            // پیدا کردن کارخانه
            $factory = Factory::where('name', $factoryName)->first();
            if (!$factory) {
                $errors[] = "❌ ردیف {$rowNumber}: کارخانه '{$factoryName}' یافت نشد";
                continue;
            }
            
            // پیدا کردن بخش
            $department = Department::where('name', $departmentName)->first();
            if (!$department) {
                $errors[] = "❌ ردیف {$rowNumber}: بخش '{$departmentName}' یافت نشد";
                continue;
            }
            
            // پیدا کردن سمت
            $position = Position::where('title', $positionName)->first();
            if (!$position) {
                $errors[] = "❌ ردیف {$rowNumber}: سمت '{$positionName}' یافت نشد";
                continue;
            }
            
            // تبدیل تاریخ شمسی
            $joinDate = null;
            try {
                $jalaliDate = str_replace('/', '-', $joinDateStr);
                $joinDate = Jalalian::fromFormat('Y-m-d', $jalaliDate)->toCarbon();
            } catch (\Exception $e) {
                $errors[] = "❌ ردیف {$rowNumber}: تاریخ ورود نامعتبر است - {$joinDateStr}";
                continue;
            }
            
            // ذخیره نهایی
            try {
                $employee = new Employee();
                $employee->first_name = $firstName;
                $employee->last_name = $lastName;
                $employee->personnel_code = $personnelCode;
                $employee->national_code = null;
                $employee->factory_id = $factory->id;
                $employee->department_id = $department->id;
                $employee->sub_department_id = null;
                $employee->position_id = $position->id;
                $employee->current_level_id = $defaultLevel ? $defaultLevel->id : 1;
                $employee->join_date = $joinDate;
                $employee->email = null;
                $employee->phone = null;
                $employee->experience_stars = 0;
                $employee->education_stars = 1;
                $employee->total_stars = 1;
                $employee->training_progress = 0;
                $employee->is_active = true;
                $employee->save();
                
                // محاسبه ستاره سابقه
                $employee->experience_stars = $employee->calculateExperienceStars();
                $total = $employee->education_stars + $employee->experience_stars;
                $employee->total_stars = min(max($total, 1), 6);
                $employee->save();
                
                $imported++;
                
            } catch (\Exception $e) {
                $errors[] = "❌ ردیف {$rowNumber}: خطا در ذخیره سازی - " . $e->getMessage();
                continue;
            }
        }
        
        fclose($handle);
        
        $message = "✅ {$imported} رکورد با موفقیت وارد شد.";
        
        if (!empty($errors)) {
            session()->flash('import_errors', $errors);
            return back()->with('warning', $message . ' (' . count($errors) . ' خطا)');
        }
        
        return redirect()->route('admin.employees.index')->with('success', $message);
    }
}