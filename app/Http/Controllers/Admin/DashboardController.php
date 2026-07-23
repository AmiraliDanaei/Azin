<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Training;
use App\Models\Level;
use App\Models\Department;
use App\Models\Position;
use App\Models\Factory;
use App\Models\Instructor;
use App\Models\ClassSession;
use App\Models\ClassEnrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ========== آمار کلی ==========
        $totalEmployees = Employee::count();
        $totalTrainings = Training::count();
        $totalInstructors = Instructor::count();
        $avgStars = Employee::avg('total_stars') ?? 0;
        $overallProgress = Employee::avg('training_progress') ?? 0;
        $avgInstructorRating = Instructor::avg('avg_rating') ?? 0;
        $totalDepartments = Department::whereNull('parent_id')->count();

        // ========== پرسنل جدید (ماه جاری) ==========
        $newEmployees = Employee::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // ========== توزیع سطوح مهارتی ==========
        $levelDistribution = Level::withCount('employees')->get()->map(function($level) use ($totalEmployees) {
            $level->percentage = $totalEmployees > 0 ? round(($level->employees_count / $totalEmployees) * 100, 1) : 0;
            return $level;
        });
        
        // ========== توزیع پرسنل در سمت‌ها ==========
        $positionDistribution = Position::where('is_active', true)
            ->withCount('employees')
            ->having('employees_count', '>', 0)
            ->orderBy('employees_count', 'desc')
            ->limit(10)
            ->get()
            ->map(function($position) use ($totalEmployees) {
                $position->percentage = $totalEmployees > 0 ? round(($position->employees_count / $totalEmployees) * 100, 1) : 0;
                return $position;
            });
        
        // ========== توزیع کارخانه‌ها ==========
        $factoryDistribution = Factory::where('is_active', true)
            ->withCount('employees')
            ->having('employees_count', '>', 0)
            ->orderBy('employees_count', 'desc')
            ->get()
            ->map(function($factory) use ($totalEmployees) {
                $factory->percentage = $totalEmployees > 0 ? round(($factory->employees_count / $totalEmployees) * 100, 1) : 0;
                return $factory;
            });

        // ========== پرجمعیت‌ترین بخش‌ها ==========
        $departmentDistribution = Department::whereNull('parent_id')
            ->withCount('employees')
            ->having('employees_count', '>', 0)
            ->orderBy('employees_count', 'desc')
            ->limit(5)
            ->get();

        // ========== توزیع ستاره‌ها ==========
        $starDistribution = [];
        for ($i = 1; $i <= 6; $i++) {
            $starDistribution[$i] = Employee::where('total_stars', $i)->count();
        }

        // ========== وضعیت آموزش پرسنل ==========
        $progressGroups = [
            '۰-۲۰٪' => Employee::whereBetween('training_progress', [0, 20])->count(),
            '۲۱-۴۰٪' => Employee::whereBetween('training_progress', [21, 40])->count(),
            '۴۱-۶۰٪' => Employee::whereBetween('training_progress', [41, 60])->count(),
            '۶۱-۸۰٪' => Employee::whereBetween('training_progress', [61, 80])->count(),
            '۸۱-۱۰۰٪' => Employee::whereBetween('training_progress', [81, 100])->count(),
        ];

        // ========== سابقه کار پرسنل ==========
        $experienceGroups = [
            'کمتر از ۱ سال' => Employee::where('join_date', '>', now()->subYear())->count(),
            '۱ تا ۳ سال' => Employee::whereBetween('join_date', [now()->subYears(3), now()->subYear()])->count(),
            '۳ تا ۵ سال' => Employee::whereBetween('join_date', [now()->subYears(5), now()->subYears(3)])->count(),
            '۵ تا ۱۰ سال' => Employee::whereBetween('join_date', [now()->subYears(10), now()->subYears(5)])->count(),
            'بیش از ۱۰ سال' => Employee::where('join_date', '<', now()->subYears(10))->count(),
        ];

        // ========== وضعیت کلاس‌ها ==========
        $classStats = [
            'در حال برگزاری' => ClassSession::where('status', 'in_progress')->count(),
            'در حال ثبت‌نام' => ClassSession::where('status', 'registering')->count(),
            'تمام شده' => ClassSession::where('status', 'completed')->count(),
            'پیش‌نویس' => ClassSession::where('status', 'draft')->count(),
        ];

        // ========== کلاس‌های در حال برگزاری ==========
        $activeClasses = ClassSession::withCount('enrollments')
            ->where('status', 'in_progress')
            ->limit(5)
            ->get();

        // ========== آخرین پرسنل اضافه شده ==========
        $latestEmployees = Employee::with(['department', 'position', 'currentLevel', 'factory'])
            ->latest()
            ->limit(5)
            ->get();
        
        // ========== اساتید برتر ==========
        $topInstructors = Instructor::withCount('trainings')
            ->with('departments')
            ->where('is_active', true)
            ->orderBy('avg_rating', 'desc')
            ->limit(5)
            ->get();

        // ============================================================
        // 🆕📊 متغیرهای نمودار خطی (ثبت‌نام و قبولی‌های ماهانه)
        // ============================================================
        $monthlyEnrollLabels = ['فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور', 'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند'];

        // دریافت تعداد ثبت‌نام‌ها به تفکیک ماه
        $monthlyEnrollRaw = ClassEnrollment::selectRaw('MONTH(created_at) as m, COUNT(*) as c')
            ->whereYear('created_at', now()->year)
            ->groupBy('m')
            ->orderBy('m')
            ->get()
            ->pluck('c', 'm')
            ->toArray();

        // دریافت تعداد قبولی‌ها به تفکیک ماه
        $monthlyPassRaw = ClassEnrollment::selectRaw('MONTH(created_at) as m, COUNT(*) as c')
            ->where('is_passed', 1)
            ->whereYear('created_at', now()->year)
            ->groupBy('m')
            ->orderBy('m')
            ->get()
            ->pluck('c', 'm')
            ->toArray();

        // تکمیل آرایه‌ها برای ۱۲ ماه (مقادیر خالی = ۰)
        $monthlyEnrollData = [];
        $monthlyPassData = [];
        for ($i = 1; $i <= 12; $i++) {
            $monthlyEnrollData[] = $monthlyEnrollRaw[$i] ?? 0;
            $monthlyPassData[] = $monthlyPassRaw[$i] ?? 0;
        }

        $user = auth()->user();
        
        return view('admin.dashboard', compact(
            'totalEmployees',
            'totalTrainings',
            'totalInstructors',
            'avgStars',
            'overallProgress',
            'avgInstructorRating',
            'totalDepartments',
            'newEmployees',
            'levelDistribution',
            'positionDistribution',
            'factoryDistribution',
            'departmentDistribution',
            'starDistribution',
            'progressGroups',
            'experienceGroups',
            'classStats',
            'activeClasses',
            'latestEmployees',
            'topInstructors',
            'monthlyEnrollLabels',
            'monthlyEnrollData',
            'monthlyPassData',
            'user'
        ));
    }
}