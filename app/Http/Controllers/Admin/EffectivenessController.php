<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\EmployeeTraining;
use App\Models\TrainingEffectiveness;
use Illuminate\Http\Request;

class EffectivenessController extends Controller
{
    public function index()
    {
        // لیست آموزش‌هایی که ۳ ماه از اتمامشون گذشته و نظرسنجی ثبت نشده
        $pendingReviews = EmployeeTraining::with(['employee', 'training'])
            ->where('completion_date', '<=', now()->subMonths(3))
            ->whereDoesntHave('effectiveness')
            ->get();
        
        $completedReviews = TrainingEffectiveness::with(['employeeTraining.employee', 'employeeTraining.training', 'supervisor'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('admin.effectiveness.index', compact('pendingReviews', 'completedReviews'));
    }
    
    public function create(EmployeeTraining $employeeTraining)
    {
        $supervisors = Employee::where('is_active', true)->get();
        return view('admin.effectiveness.create', compact('employeeTraining', 'supervisors'));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_training_id' => 'required|exists:employee_trainings,id',
            'supervisor_id' => 'nullable|exists:employees,id',
            'effectiveness_score' => 'required|integer|min:0|max:100',
            'feedback' => 'nullable|string',
            'survey_date' => 'required|date',
            'is_effective' => 'boolean',
        ]);
        
        $effectiveness = TrainingEffectiveness::create($validated);
        
        // بروزرسانی امتیاز اثربخشی پرسنل
        $employeeTraining = EmployeeTraining::find($validated['employee_training_id']);
        $employee = $employeeTraining->employee;
        
        $avgScore = TrainingEffectiveness::whereHas('employeeTraining', function($q) use ($employee) {
            $q->where('employee_id', $employee->id);
        })->avg('effectiveness_score') ?? 0;
        
        $employee->total_effectiveness_score = $avgScore;
        $employee->effectiveness_count = TrainingEffectiveness::whereHas('employeeTraining', function($q) use ($employee) {
            $q->where('employee_id', $employee->id);
        })->count();
        $employee->save();
        
        return redirect()->route('admin.effectiveness.index')
            ->with('success', 'نظرسنجی اثربخشی با موفقیت ثبت شد.');
    }
    
    public function show(TrainingEffectiveness $effectiveness)
    {
        return view('admin.effectiveness.show', compact('effectiveness'));
    }
    
    public function destroy(TrainingEffectiveness $effectiveness)
    {
        $effectiveness->delete();
        return back()->with('success', 'نظرسنجی حذف شد.');
    }
}