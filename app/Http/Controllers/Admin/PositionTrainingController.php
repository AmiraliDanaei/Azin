<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Position;
use App\Models\Training;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PositionTrainingController extends Controller
{
    /**
     * نمایش لیست سمت‌ها (مثل لیست پرسنل)
     */
    public function index(Request $request)
    {
        $query = Position::where('is_active', true);
        
        // جستجوی متن آزاد (فقط همین)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }
        
        $positions = $query->orderBy('title')->paginate(15);
        
        // محاسبه تعداد آموزش‌های هر سمت
        foreach ($positions as $position) {
            $position->trainings_count = DB::table('position_training')
                ->where('position_id', $position->id)
                ->count();
        }
        
        return view('admin.position-trainings.index', compact('positions'));
    }
    
    /**
     * نمایش جزئیات آموزش‌های یک سمت (مشاهده)
     */
    public function show($id)
    {
        $position = Position::findOrFail($id);
        
        // دریافت آموزش‌های این سمت
        $trainingIds = DB::table('position_training')
            ->where('position_id', $id)
            ->pluck('training_id');
        
        $trainings = Training::whereIn('id', $trainingIds)
            ->where('is_active', true)
            ->orderBy('title')
            ->get();
        
        return view('admin.position-trainings.show', compact('position', 'trainings'));
    }
    
    /**
     * نمایش صفحه مدیریت آموزش‌های یک سمت (با چک‌باکس)
     */
    public function edit($id)
    {
        $position = Position::findOrFail($id);
        
        // لیست همه آموزش‌های فعال
        $trainings = Training::where('is_active', true)->orderBy('title')->get();
        
        // آموزش‌های انتخاب شده برای این سمت
        $selectedTrainingIds = DB::table('position_training')
            ->where('position_id', $id)
            ->pluck('training_id')
            ->toArray();
        
        return view('admin.position-trainings.edit', compact('position', 'trainings', 'selectedTrainingIds'));
    }
    
    /**
     * بروزرسانی آموزش‌های مورد نیاز سمت
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'training_ids' => 'nullable|array',
            'training_ids.*' => 'exists:trainings,id',
        ]);
        
        $trainingIds = $request->training_ids ?? [];
        
        // حذف ارتباطات قبلی
        DB::table('position_training')->where('position_id', $id)->delete();
        
        // اضافه کردن ارتباطات جدید
        foreach ($trainingIds as $trainingId) {
            DB::table('position_training')->insert([
                'position_id' => $id,
                'training_id' => $trainingId,
                'is_required' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        
        // بروزرسانی ستاره‌های پرسنل این سمت
        $employees = Employee::where('position_id', $id)->get();
        foreach ($employees as $employee) {
            $employee->updateStars();
            $employee->checkAndUpgradeLevel();
        }
        
        $position = Position::find($id);
        
        return redirect()->route('admin.position-trainings.index')
            ->with('success', "آموزش‌های مورد نیاز سمت «{$position->title}» با موفقیت بروزرسانی شد.");
    }
}