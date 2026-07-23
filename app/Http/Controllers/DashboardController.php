<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Training;
use App\Models\Level;
use App\Models\Department;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEmployees = Employee::count();
        $totalTrainings = Training::count();
        $avgStars = Employee::avg('total_stars') ?? 0;
        $overallProgress = Employee::avg('training_progress') ?? 0;
        
        $levelDistribution = Level::withCount('employees')->get()->map(function($level) use ($totalEmployees) {
            $level->percentage = $totalEmployees > 0 ? round(($level->employees_count / $totalEmployees) * 100, 1) : 0;
            return $level;
        });
        
        $departmentDistribution = Department::whereNull('parent_id')
            ->withCount('employees')
            ->having('employees_count', '>', 0)
            ->orderBy('employees_count', 'desc')
            ->limit(5)
            ->get();
        
        $latestEmployees = Employee::with(['department', 'position', 'currentLevel'])
            ->latest()
            ->limit(5)
            ->get();
        
        return view('admin.dashboard', compact(
            'totalEmployees',
            'totalTrainings',
            'avgStars',
            'overallProgress',
            'levelDistribution',
            'departmentDistribution',
            'latestEmployees'
        ));
    }
}