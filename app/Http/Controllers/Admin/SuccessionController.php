<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SuccessionController extends Controller
{
    /**
     * صفحه اصلی جانشین‌پروری
     */
    public function index()
    {
        $positions = Position::where('is_active', true)->get();
        $employees = Employee::with(['position', 'factory', 'currentLevel', 'positionCoverages'])
            ->where('is_active', true)
            ->get();
        
        return view('admin.succession.index', compact('positions', 'employees'));
    }
    
    /**
     * جستجوی AJAX برای پرسنل (جستجوی زنده)
     */
    public function searchAjax(Request $request)
    {
        $keyword = $request->keyword;
        
        if (empty($keyword) || strlen($keyword) < 2) {
            return response()->json([]);
        }
        
        $employees = Employee::where('is_active', true)
            ->where(function($q) use ($keyword) {
                $q->where('first_name', 'like', "%{$keyword}%")
                  ->orWhere('last_name', 'like', "%{$keyword}%")
                  ->orWhere('personnel_code', 'like', "%{$keyword}%");
            })
            ->with(['position', 'factory'])
            ->limit(10)
            ->get();
        
        $result = $employees->map(function($emp) {
            return [
                'id' => $emp->id,
                'full_name' => $emp->full_name,
                'personnel_code' => $emp->personnel_code,
                'position_title' => $emp->position->title ?? 'نامشخص',
                'position_id' => $emp->position_id,
                'factory_name' => $emp->factory->name ?? '---',
            ];
        });
        
        return response()->json($result);
    }

    /**
     * دریافت جانشین‌های بالقوه برای یک پرسنل (AJAX)
     * ✅ نسخه جدید - استفاده از متد getPotentialSuccessors در مدل Employee
     */
    public function getSuccessors($employeeId)
    {
        $employee = Employee::with(['position', 'factory', 'department', 'currentLevel'])
            ->findOrFail($employeeId);

        // ========== دریافت جانشین‌های بالقوه از متد مدل ==========
        $successors = $employee->getPotentialSuccessors();

        $positionTitle = $employee->position?->title ?? 'نامشخص';
        $positionId    = $employee->position_id;

        // ========== جانشین رسمی ==========
        $officialSuccessorId = null;
        if ($employee->position && $employee->position->default_successor_id) {
            $officialSuccessorId = $employee->position->default_successor_id;
        }

        // ========== تبدیل به فرمت JSON ==========
        $result = $successors->map(function ($item) use ($officialSuccessorId) {
            $emp = $item['employee'];

            // بررسی جانشین رسمی
            $isOfficial = ($officialSuccessorId && $emp->id === $officialSuccessorId);

            return [
                'id'              => $emp->id,
                'name'            => $emp->full_name,
                'code'            => $emp->personnel_code,
                'photo'           => $emp->photo_url,
                'position'        => $emp->position?->title ?? '---',
                'factory'         => $emp->factory?->name ?? '---',
                'department'      => $emp->department?->name ?? '---',
                'level'           => $emp->currentLevel?->title ?? 'نامشخص',
                'level_color'     => $emp->level_color ?? '#6b7280',
                'level_number'    => $emp->currentLevel?->level_number ?? 1,
                'score'           => $item['score'],
                'training_match'  => $item['training_match'],
                'priority'        => $item['priority'],
                'priority_color'  => $item['priority_color'],
                'recommendation'  => $item['recommendation'],
                'same_dept'       => $item['same_dept'],
                'same_factory'    => $item['same_factory'],
                'is_official'     => $isOfficial,
            ];
        });

        return response()->json([
            'position_title' => $positionTitle,
            'position_id'    => $positionId,
            'successors'     => $result->values(),
        ]);
    }

    /**
     * ثبت جانشین رسمی (AJAX)
     */
    public function setOfficialAjax(Request $request)
    {
        $request->validate([
            'position_id' => 'required|exists:positions,id',
            'successor_id' => 'required|exists:employees,id',
        ]);
        
        $position = Position::find($request->position_id);
        $position->default_successor_id = $request->successor_id;
        $position->save();
        
        $successor = Employee::find($request->successor_id);
        
        return response()->json([
            'success' => true,
            'message' => "✅ جانشین رسمی پست «{$position->title}» با موفقیت ثبت شد. ({$successor->full_name})"
        ]);
    }

    /**
     * حذف جانشین رسمی (AJAX)
     */
    public function removeOfficialAjax($positionId)
    {
        $position = Position::find($positionId);
        
        if (!$position) {
            return response()->json([
                'success' => false,
                'message' => 'پست مورد نظر یافت نشد.'
            ], 404);
        }
        
        $position->default_successor_id = null;
        $position->save();
        
        return response()->json([
            'success' => true,
            'message' => "✅ جانشین رسمی پست «{$position->title}» با موفقیت حذف شد."
        ]);
    }

    /**
     * جستجوی پیشرفته (نسخه غیر AJAX - برای فرم)
     */
    public function search(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
        ]);
        
        $employee = Employee::with([
            'position',
            'factory',
            'department',
            'currentLevel',
            'positionCoverages.position',
            'completedTrainings'
        ])->find($request->employee_id);
        
        // ========== پیدا کردن جانشین‌های بالقوه ==========
        $potentialSuccessors = Employee::where('is_active', true)
            ->where('id', '!=', $employee->id)
            ->whereHas('positionCoverages', function($q) use ($employee) {
                $q->where('position_id', $employee->position_id);
            })
            ->with([
                'position',
                'factory',
                'department',
                'currentLevel',
                'positionCoverages'
            ])
            ->get();
        
        // ========== امتیازدهی به جانشین‌ها ==========
        $scoredSuccessors = [];
        foreach ($potentialSuccessors as $successor) {
            $levelScore = $successor->currentLevel->level_number ?? 1;
            $factoryScore = ($successor->factory_id == $employee->factory_id) ? 10 : 0;
            $departmentScore = ($successor->department_id == $employee->department_id) ? 5 : 0;
            $years = (int) now()->diffInYears($successor->join_date);
            $experienceScore = min(floor($years / 2), 5);
            $coverageScore = $successor->positionCoverages->count() * 2;
            
            $totalScore = $levelScore + $factoryScore + $departmentScore + $experienceScore + $coverageScore;
            
            $targetPosition = $employee->position;
            $targetTrainings = $targetPosition ? $targetPosition->requiredTrainings()->pluck('training_id')->toArray() : [];
            $completedTrainings = $successor->completedTrainings()->pluck('training_id')->toArray();
            
            $matchCount = count(array_intersect($targetTrainings, $completedTrainings));
            $trainingMatchPercent = empty($targetTrainings) ? 100 : round(($matchCount / count($targetTrainings)) * 100, 1);
            
            $scoredSuccessors[] = [
                'employee' => $successor,
                'score' => $totalScore,
                'level' => $successor->currentLevel->title ?? 'نامشخص',
                'level_number' => $successor->currentLevel->level_number ?? 1,
                'level_color' => $successor->currentLevel->color_code ?? '#6b7280',
                'coverage_count' => $successor->positionCoverages->count() + 1,
                'training_match' => $trainingMatchPercent,
                'factory_match' => $successor->factory_id == $employee->factory_id,
                'department_match' => $successor->department_id == $employee->department_id,
                'experience_years' => $years,
            ];
        }
        
        usort($scoredSuccessors, fn($a, $b) => $b['score'] <=> $a['score']);
        
        // ========== جانشین رسمی ==========
        $officialSuccessor = null;
        if ($employee->position && $employee->position->default_successor_id) {
            $officialSuccessor = Employee::with(['position', 'factory', 'currentLevel'])
                ->find($employee->position->default_successor_id);
        }
        
        $positions = Position::where('is_active', true)->get();
        $employees = Employee::with(['position', 'factory', 'currentLevel', 'positionCoverages'])
            ->where('is_active', true)
            ->get();
        
        return view('admin.succession.index', compact(
            'employee',
            'potentialSuccessors',
            'scoredSuccessors',
            'officialSuccessor',
            'positions',
            'employees'
        ));
    }
}