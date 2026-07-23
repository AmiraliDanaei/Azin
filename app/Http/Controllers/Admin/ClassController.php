<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Training;
use App\Models\ClassSession;
use App\Models\Employee;
use App\Models\ClassEnrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Morilog\Jalali\Jalalian;

class ClassController extends Controller
{
    public function index(Request $request)
    {
        $query = ClassSession::with('training');
        
        // فیلتر بر اساس کارخانه
        if ($request->filled('factory_id')) {
            $query->whereHas('training', function($q) use ($request) {
                $q->where('factory_id', $request->factory_id);
            });
        }
        
        $classes = $query->orderBy('created_at', 'desc')->paginate(15);
        $factories = \App\Models\Factory::where('is_active', true)->get();
        
        return view('admin.classes.index', compact('classes', 'factories'));
    }
    
    public function create()
    {
        $trainings = Training::where('is_active', true)->get();
        return view('admin.classes.create', compact('trainings'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'training_id' => 'required|exists:trainings,id',
            'title' => 'required|string|max:255',
            'code' => 'required|unique:class_sessions',
            'start_date' => 'required|string',
            'end_date' => 'required|string',
            'total_sessions' => 'required|integer|min:1',
            'max_absence' => 'nullable|integer|min:0',
            'capacity' => 'nullable|integer|min:1',
            'status' => 'required|in:draft,registering,in_progress,completed',
            'description' => 'nullable|string',
        ]);
        
        // تبدیل تاریخ شمسی به میلادی
        $start_date = Jalalian::fromFormat('Y/m/d', $request->start_date)->toCarbon();
        $end_date = Jalalian::fromFormat('Y/m/d', $request->end_date)->toCarbon();
        
        ClassSession::create([
            'training_id' => $request->training_id,
            'title' => $request->title,
            'code' => $request->code,
            'start_date' => $start_date,
            'end_date' => $end_date,
            'total_sessions' => $request->total_sessions,
            'max_absence' => $request->filled('max_absence') ? $request->max_absence : null,
            'capacity' => $request->capacity,
            'status' => $request->status,
            'description' => $request->description,
        ]);
        
        return redirect()->route('admin.classes.index')
            ->with('success', 'کلاس با موفقیت ایجاد شد.');
    }
    
    public function show($id)
    {
        $class = ClassSession::with('training')->findOrFail($id);
        
        // دریافت آموزش مربوط به این کلاس
        $training = $class->training;
        
        // پیدا کردن سمت‌هایی که این آموزش برای آنها الزامی است
        $relatedPositions = DB::table('position_training')
            ->where('training_id', $training->id)
            ->pluck('position_id')
            ->toArray();
        
        // پرسنل ثبت‌نام شده
        $enrollments = ClassEnrollment::with(['employee.factory', 'employee.department', 'employee.position', 'employee.positions'])
            ->where('class_session_id', $id)
            ->get();
        
        $enrolledIds = $enrollments->pluck('employee_id')->toArray();
        
        // فقط پرسنلی که سمت آنها با این آموزش مرتبط است و هنوز ثبت‌نام نکرده‌اند
        $availableEmployees = Employee::where('is_active', true)
            ->whereNotIn('id', $enrolledIds)
            ->where(function($query) use ($relatedPositions) {
                if (!empty($relatedPositions)) {
                    // سمت عادی
                    $query->whereIn('position_id', $relatedPositions);
                    // اگر چندسمتی است
                    $query->orWhereHas('positions', function($q) use ($relatedPositions) {
                        $q->whereIn('position_id', $relatedPositions);
                    });
                }
            })
            ->with(['factory', 'department', 'position'])
            ->get();
        
        return view('admin.classes.show', compact('class', 'enrollments', 'availableEmployees', 'training'));
    }
    
    public function edit($id)
    {
        $class = ClassSession::findOrFail($id);
        $trainings = Training::where('is_active', true)->get();
        return view('admin.classes.edit', compact('class', 'trainings'));
    }
    
    public function update(Request $request, $id)
    {
        $class = ClassSession::findOrFail($id);
        
        $request->validate([
            'training_id' => 'required|exists:trainings,id',
            'title' => 'required|string|max:255',
            'code' => 'required|unique:class_sessions,code,' . $id,
            'start_date' => 'required|string',
            'end_date' => 'required|string',
            'total_sessions' => 'required|integer|min:1',
            'max_absence' => 'nullable|integer|min:0',
            'capacity' => 'nullable|integer|min:1',
            'status' => 'required|in:draft,registering,in_progress,completed',
            'description' => 'nullable|string',
        ]);
        
        // تبدیل تاریخ شمسی به میلادی
        $start_date = Jalalian::fromFormat('Y/m/d', $request->start_date)->toCarbon();
        $end_date = Jalalian::fromFormat('Y/m/d', $request->end_date)->toCarbon();
        
        $class->update([
            'training_id' => $request->training_id,
            'title' => $request->title,
            'code' => $request->code,
            'start_date' => $start_date,
            'end_date' => $end_date,
            'total_sessions' => $request->total_sessions,
            'max_absence' => $request->filled('max_absence') ? $request->max_absence : null,
            'capacity' => $request->capacity,
            'status' => $request->status,
            'description' => $request->description,
        ]);
        
        return redirect()->route('admin.classes.index')
            ->with('success', 'کلاس با موفقیت بروزرسانی شد.');
    }
    
    public function destroy($id)
    {
        $class = ClassSession::findOrFail($id);
        
        // حذف ثبت‌نام‌های مرتبط
        ClassEnrollment::where('class_session_id', $id)->delete();
        
        // حذف کلاس
        $class->delete();
        
        return redirect()->route('admin.classes.index')
            ->with('success', 'کلاس با موفقیت حذف شد.');
    }
    
    public function enroll(Request $request, $id)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
        ]);
        
        $exists = ClassEnrollment::where('class_session_id', $id)
            ->where('employee_id', $request->employee_id)
            ->exists();
        
        if ($exists) {
            return back()->with('error', 'این پرسنل قبلاً ثبت‌نام شده است.');
        }
        
        ClassEnrollment::create([
            'class_session_id' => $id,
            'employee_id' => $request->employee_id,
            'enrollment_date' => now(),
            'score' => null,
            'absence_count' => 0,
            'is_passed' => false,
        ]);
        
        return back()->with('success', 'پرسنل با موفقیت ثبت‌نام شد.');
    }
    
    /**
     * حذف ثبت‌نام یک پرسنل از کلاس
     * متد: DELETE
     * Route: admin.classes.unenroll
     */
    public function unenroll($id)
    {
        $enrollment = ClassEnrollment::findOrFail($id);
        $enrollment->delete();
        
        return back()->with('success', 'ثبت‌نام با موفقیت حذف شد.');
    }
    
    // ========== متد bulkUpdateGrades ==========
    /**
     * بروزرسانی دسته‌جمعی نمرات و غیبت‌ها
     * قوانین:
     * - قبولی: نمره >= نمره قبولی AND غیبت <= حداکثر غیبت مجاز
     * - حداکثر غیبت مجاز از متد getMaxAbsenceAllowed() کلاس گرفته می‌شود
     */
    public function bulkUpdateGrades(Request $request, $id)
    {
        $scores = $request->scores ?? [];
        $absences = $request->absences ?? [];
        $class = ClassSession::with('training')->findOrFail($id);
        $passScore = $class->training->pass_score ?? 60;
        $maxAbsence = $class->getMaxAbsenceAllowed();
        
        foreach ($scores as $enrollmentId => $score) {
            $enrollment = ClassEnrollment::find($enrollmentId);
            if ($enrollment) {
                $enrollment->score = $score;
                $enrollment->absence_count = $absences[$enrollmentId] ?? 0;
                $enrollment->is_passed = ($enrollment->score >= $passScore && $enrollment->absence_count <= $maxAbsence);
                $enrollment->save();
                
                if ($enrollment->is_passed) {
                    $employee = $enrollment->employee;
                    $alreadyCompleted = $employee->completedTrainings()
                        ->where('training_id', $class->training_id)
                        ->exists();
                    
                    if (!$alreadyCompleted) {
                        $employee->completedTrainings()->attach($class->training_id, [
                            'completion_date' => now(),
                            'score' => $score,
                            'survey_result' => json_encode(['class_session_id' => $id]),
                            'certificate_number' => 'CER-' . $employee->personnel_code . '-' . $class->training->code . '-' . now()->format('Ymd'),
                        ]);
                        $employee->updateStars();
                        $employee->checkAndUpgradeLevel();
                    }
                }
            }
        }
        
        return redirect()->route('admin.classes.grades', $id)
            ->with('success', 'نمرات و غیبت‌ها با موفقیت ثبت شد.');
    }
    // ========== پایان متد bulkUpdateGrades ==========
    
    /**
     * نمایش صفحه نمرات کلاس (لیست پرسنل با نمرات و غیبت‌ها)
     * متد: GET
     * Route: admin.classes.grades
     */
    public function grades($id)
    {
        $class = ClassSession::with('training')->findOrFail($id);
        
        $enrollments = ClassEnrollment::with('employee.factory', 'employee.department')
            ->where('class_session_id', $id)
            ->get();
        
        return view('admin.classes.grades', compact('class', 'enrollments'));
    }
    
    // ========== متدهای Ajax ==========
    
    /**
     * بروزرسانی یک نمره یا غیبت از طریق Ajax
     * Route: admin.classes.ajax.update
     */
    public function ajaxUpdate(Request $request)
    {
        $id = $request->id;
        $type = $request->type;
        $value = $request->value;
        $classId = $request->class_id;
        
        $enrollment = ClassEnrollment::find($id);
        if (!$enrollment) {
            return response()->json(['success' => false, 'message' => 'یافت نشد']);
        }
        
        if ($type == 'score') {
            $enrollment->score = $value;
        } elseif ($type == 'absence') {
            $enrollment->absence_count = $value;
        }
        
        $class = ClassSession::find($classId);
        $passScore = $class->training->pass_score ?? 60;
        $maxAbsence = $class->getMaxAbsenceAllowed();
        $enrollment->is_passed = ($enrollment->score >= $passScore && $enrollment->absence_count <= $maxAbsence);
        $enrollment->save();
        
        // اگر قبول شد در آموزش‌های پرسنل ثبت کن
        if ($enrollment->is_passed) {
            $employee = $enrollment->employee;
            $alreadyCompleted = $employee->completedTrainings()
                ->where('training_id', $class->training_id)
                ->exists();
            
            if (!$alreadyCompleted) {
                $employee->completedTrainings()->attach($class->training_id, [
                    'completion_date' => now(),
                    'score' => $enrollment->score,
                    'survey_result' => json_encode(['class_session_id' => $classId]),
                    'certificate_number' => 'CER-' . $employee->personnel_code . '-' . $class->training->code . '-' . now()->format('Ymd'),
                ]);
                $employee->updateStars();
                $employee->checkAndUpgradeLevel();
            }
        }
        
        return response()->json([
            'success' => true,
            'is_passed' => $enrollment->is_passed,
            'score' => $enrollment->score,
            'message' => 'با موفقیت ذخیره شد'
        ]);
    }
    
    /**
     * بروزرسانی همه نمرات و غیبت‌ها از طریق Ajax
     * Route: admin.classes.ajax.update.all
     */
    public function ajaxUpdateAll(Request $request)
    {
        $classId = $request->class_id;
        $data = $request->data;
        $class = ClassSession::find($classId);
        $passScore = $class->training->pass_score ?? 60;
        $maxAbsence = $class->getMaxAbsenceAllowed();
        $results = [];
        
        foreach ($data as $item) {
            $enrollment = ClassEnrollment::find($item['id']);
            if ($enrollment) {
                $enrollment->score = $item['score'];
                $enrollment->absence_count = $item['absence'];
                $enrollment->is_passed = ($enrollment->score >= $passScore && $enrollment->absence_count <= $maxAbsence);
                $enrollment->save();
                
                // اگر قبول شد در آموزش‌های پرسنل ثبت کن
                if ($enrollment->is_passed) {
                    $employee = $enrollment->employee;
                    $alreadyCompleted = $employee->completedTrainings()
                        ->where('training_id', $class->training_id)
                        ->exists();
                    
                    if (!$alreadyCompleted) {
                        $employee->completedTrainings()->attach($class->training_id, [
                            'completion_date' => now(),
                            'score' => $enrollment->score,
                            'survey_result' => json_encode(['class_session_id' => $classId]),
                            'certificate_number' => 'CER-' . $employee->personnel_code . '-' . $class->training->code . '-' . now()->format('Ymd'),
                        ]);
                        $employee->updateStars();
                        $employee->checkAndUpgradeLevel();
                    }
                }
                
                $results[] = [
                    'id' => $enrollment->id,
                    'is_passed' => $enrollment->is_passed,
                    'score' => $enrollment->score
                ];
            }
        }
        
        return response()->json([
            'success' => true,
            'results' => $results,
            'message' => 'همه نمرات با موفقیت ذخیره شد'
        ]);
    }
    
    /**
     * حذف ثبت‌نامه از طریق Ajax
     * Route: admin.classes.ajax.delete
     */
    public function ajaxDelete(Request $request)
    {
        $enrollment = ClassEnrollment::find($request->id);
        if ($enrollment) {
            $enrollment->delete();
            return response()->json(['success' => true, 'message' => 'ثبت‌نامه با موفقیت حذف شد']);
        }
        return response()->json(['success' => false, 'message' => 'یافت نشد']);
    }
    
    // ========== پایان متدهای Ajax ==========
}