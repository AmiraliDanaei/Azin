<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Training;
use Illuminate\Http\Request;
use Morilog\Jalali\Jalalian;

class EmployeeTrainingController extends Controller
{
    public function store(Request $request, Employee $employee, Training $training)
    {
        $validated = $request->validate([
            'completion_date' => 'required|date',
            'score' => 'required|integer|min:0|max:100',
            'survey_result' => 'nullable|array',
        ]);
        
        // ثبت گذراندن آموزش
        $employee->completedTrainings()->attach($training->id, [
            'completion_date' => $validated['completion_date'],
            'score' => $validated['score'],
            'survey_result' => json_encode($validated['survey_result'] ?? []),
            'certificate_number' => 'CER-' . $employee->personnel_code . '-' . $training->code . '-' . now()->format('Ymd'),
        ]);
        
        // بروزرسانی ستاره‌ها و پیشرفت
        $employee->updateStars();
        
        // بررسی ارتقای سطح
        $employee->checkAndUpgradeLevel();
        
        return redirect()->route('admin.employees.show', $employee)
            ->with('success', 'گذراندن آموزش با موفقیت ثبت شد.');
    }
    
    public function destroy(Employee $employee, Training $training)
    {
        $employee->completedTrainings()->detach($training->id);
        
        // بروزرسانی مجدد ستاره‌ها
        $employee->updateStars();
        
        return redirect()->route('admin.employees.show', $employee)
            ->with('success', 'آموزش از لیست گذرانده شده حذف شد.');
    }
    
    /**
     * ثبت نمره مستقیم برای آموزش (از طریق کلاس یا مستقیم)
     * این متد از فرمت تاریخ شمسی پشتیبانی می‌کند
     * ✅ اضافه شده: note و instructor_id
     */
    public function directGrade(Request $request, Employee $employee, Training $training)
    {
        $request->validate([
            'score' => 'required|integer|min:0|max:100',
            'completion_date' => 'required|string',
            'absence_count' => 'nullable|integer|min:0',
            'class_session_id' => 'nullable|exists:class_sessions,id',
            'survey_result' => 'nullable|string',
            'note' => 'nullable|string|max:500',           // ← جدید: توضیحات
            'instructor_id' => 'nullable|exists:instructors,id',  // ← جدید: استاد
        ]);
        
        // ========== تبدیل تاریخ شمسی به میلادی ==========
        try {
            $completionDate = Jalalian::fromFormat('Y/m/d', $request->completion_date)->toCarbon();
        } catch (\Exception $e) {
            // اگر با اسلش مشکل داشت، با خط تیره امتحان کن
            try {
                $dateWithSlash = str_replace('-', '/', $request->completion_date);
                $completionDate = Jalalian::fromFormat('Y/m/d', $dateWithSlash)->toCarbon();
            } catch (\Exception $e2) {
                return back()->withErrors(['completion_date' => 'فرمت تاریخ صحیح نیست. مثال: 1404/01/15'])
                    ->withInput();
            }
        }
        // ========== پایان تبدیل تاریخ ==========
        
        // بررسی اینکه آیا قبلاً این آموزش را گذرانده؟
        $alreadyCompleted = $employee->completedTrainings()
            ->where('training_id', $training->id)
            ->exists();
        
        if ($alreadyCompleted) {
            return back()->with('error', 'این پرسنل قبلاً این آموزش را گذرانده است.');
        }
        
        // محاسبه قبولی
        $isPassed = ($request->score >= $training->pass_score);
        
        // ========== ثبت در جدول employee_trainings با فیلدهای جدید ==========
        $employee->completedTrainings()->attach($training->id, [
            'completion_date' => $completionDate,
            'score' => $request->score,
            'note' => $request->note,                    // ← ذخیره توضیحات
            'instructor_id' => $request->instructor_id,  // ← ذخیره استاد
            'survey_result' => json_encode([
                'source' => 'direct_grade',
                'absence_count' => $request->absence_count ?? 0,
                'class_session_id' => $request->class_session_id,
                'registered_by' => auth()->user()->id ?? null,
                'registered_at' => now()->toDateTimeString(),
            ]),
            'certificate_number' => 'CER-' . $employee->personnel_code . '-' . $training->code . '-' . now()->format('Ymd'),
        ]);
        // ========== پایان ثبت ==========
        
        // اگر کلاسی وجود داشت، در class_enrollments هم ثبت کن
        if ($request->filled('class_session_id')) {
            $classEnrollment = \App\Models\ClassEnrollment::updateOrCreate(
                [
                    'class_session_id' => $request->class_session_id,
                    'employee_id' => $employee->id,
                ],
                [
                    'score' => $request->score,
                    'absence_count' => $request->absence_count ?? 0,
                    'is_passed' => $isPassed,
                    'enrollment_date' => now(),
                ]
            );
        }
        
        // بروزرسانی ستاره و سطح پرسنل
        $employee->updateStars();
        $employee->checkAndUpgradeLevel();
        
        $status = $isPassed ? 'قبول' : 'مردود';
        $instructorName = $request->instructor_id ? \App\Models\Instructor::find($request->instructor_id)?->full_name : 'نامشخص';
        
        return redirect()->route('admin.employees.show', $employee)
            ->with('success', "✅ آموزش «{$training->title}» با نمره {$request->score} ({$status}) برای {$employee->full_name} ثبت شد." . 
                ($request->note ? " | توضیحات: {$request->note}" : ""));
    }
    
    /**
     * ویرایش نمره آموزش گذرانده شده
     */
    public function updateGrade(Request $request, $trainingId)
    {
        $request->validate([
            'score' => 'required|integer|min:0|max:100',
            'completion_date' => 'required|string',
        ]);
        
        // تبدیل تاریخ شمسی به میلادی
        try {
            $completionDate = Jalalian::fromFormat('Y/m/d', $request->completion_date)->toCarbon();
        } catch (\Exception $e) {
            try {
                $dateWithSlash = str_replace('-', '/', $request->completion_date);
                $completionDate = Jalalian::fromFormat('Y/m/d', $dateWithSlash)->toCarbon();
            } catch (\Exception $e2) {
                return back()->withErrors(['completion_date' => 'فرمت تاریخ صحیح نیست. مثال: 1404/01/15']);
            }
        }
        
        // پیدا کردن پرسنل از طریق رابطه
        $employee = Employee::whereHas('completedTrainings', function($q) use ($trainingId) {
            $q->where('training_id', $trainingId);
        })->first();
        
        if (!$employee) {
            return back()->with('error', 'آموزش یافت نشد.');
        }
        
        // دریافت training برای محاسبه قبولی در پیام
        $training = Training::find($trainingId);
        
        // بروزرسانی نمره و تاریخ در جدول pivot
        $employee->completedTrainings()->updateExistingPivot($trainingId, [
            'score' => $request->score,
            'completion_date' => $completionDate,
        ]);
        
        // بروزرسانی ستاره‌ها و سطح پرسنل
        $employee->updateStars();
        $employee->checkAndUpgradeLevel();
        
        $status = ($request->score >= ($training->pass_score ?? 60)) ? 'قبول' : 'مردود';
        
        return redirect()->route('admin.employees.show', $employee)
            ->with('success', "✅ نمره آموزش «{$training->title}» به {$request->score} ({$status}) ویرایش شد.");
    }
}