<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Training;
use App\Models\Level;
use App\Models\Position;
use App\Models\Department;
use App\Models\Instructor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TrainingController extends Controller
{
    public function index()
    {
        $trainings = Training::with(['level', 'position', 'department'])->paginate(20);
        return view('admin.trainings.index', compact('trainings'));
    }

    public function create()
    {
        $levels = Level::all();
        $positions = Position::where('is_active', true)->get();
        $departments = Department::whereNull('parent_id')->where('is_active', true)->get();
        $instructors = Instructor::where('is_active', true)->get();
        
        return view('admin.trainings.create', compact('levels', 'positions', 'departments', 'instructors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'code' => 'required|unique:trainings',
            'description' => 'nullable|string',
            'duration_hours' => 'required|integer|min:1',
            'pass_score' => 'required|integer|min:0|max:100',
            'level_id' => 'nullable|exists:levels,id',
            'department_id' => 'nullable|exists:departments,id',
            'is_active' => 'boolean',
            'start_date' => 'nullable|string',
            'end_date' => 'nullable|string',
            'instructor_ids' => 'nullable|array',
            'instructor_ids.*' => 'exists:instructors,id',
            'position_ids' => 'nullable|array',
            'position_ids.*' => 'exists:positions,id',
        ]);
        
        $training = Training::create($validated);
        
        // ========== ذخیره ارتباط با سمت‌ها ==========
        $positionIds = $request->position_ids ?? [];
        foreach ($positionIds as $positionId) {
            DB::table('position_training')->insert([
                'position_id' => $positionId,
                'training_id' => $training->id,
                'is_required' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        // ========== پایان ذخیره ارتباط با سمت‌ها ==========
        
        // ذخیره اساتید
        if ($request->has('instructor_ids')) {
            $training->instructors()->sync($request->instructor_ids);
        }
        
        return redirect()->route('admin.trainings.index')
            ->with('success', '✅ آموزش با موفقیت ثبت شد.');
    }

    public function show(Training $training)
    {
        $training->load('instructors');
        return view('admin.trainings.show', compact('training'));
    }

    public function edit(Training $training)
    {
        $levels = Level::all();
        $positions = Position::where('is_active', true)->get();
        $departments = Department::whereNull('parent_id')->where('is_active', true)->get();
        $instructors = Instructor::where('is_active', true)->get();
        
        // دریافت سمت‌هایی که این آموزش به آنها اختصاص داده شده
        $selectedPositionIds = DB::table('position_training')
            ->where('training_id', $training->id)
            ->pluck('position_id')
            ->toArray();
        
        $training->load('instructors');
        
        return view('admin.trainings.edit', compact(
            'training', 
            'levels', 
            'positions', 
            'departments', 
            'instructors',
            'selectedPositionIds'
        ));
    }

    public function update(Request $request, Training $training)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'code' => 'required|unique:trainings,code,' . $training->id,
            'description' => 'nullable|string',
            'duration_hours' => 'required|integer|min:1',
            'pass_score' => 'required|integer|min:0|max:100',
            'level_id' => 'nullable|exists:levels,id',
            'department_id' => 'nullable|exists:departments,id',
            'is_active' => 'boolean',
            'start_date' => 'nullable|string',
            'end_date' => 'nullable|string',
            'instructor_ids' => 'nullable|array',
            'instructor_ids.*' => 'exists:instructors,id',
            'position_ids' => 'nullable|array',
            'position_ids.*' => 'exists:positions,id',
        ]);
        
        $training->update($validated);
        
        // ========== ذخیره ارتباط با سمت‌ها ==========
        $positionIds = $request->position_ids ?? [];
        
        // حذف ارتباطات قبلی
        DB::table('position_training')->where('training_id', $training->id)->delete();
        
        // اضافه کردن ارتباطات جدید
        foreach ($positionIds as $positionId) {
            DB::table('position_training')->insert([
                'position_id' => $positionId,
                'training_id' => $training->id,
                'is_required' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        // ========== پایان ذخیره ارتباط با سمت‌ها ==========
        
        // بروزرسانی اساتید
        if ($request->has('instructor_ids')) {
            $training->instructors()->sync($request->instructor_ids);
        } else {
            $training->instructors()->sync([]);
        }
        
        return redirect()->route('admin.trainings.index')
            ->with('success', '✅ آموزش با موفقیت بروزرسانی شد.');
    }

    public function destroy(Training $training)
    {
        // حذف ارتباط با سمت‌ها
        DB::table('position_training')->where('training_id', $training->id)->delete();
        
        // حذف ارتباط با اساتید
        $training->instructors()->detach();
        
        $training->delete();
        
        return redirect()->route('admin.trainings.index')
            ->with('success', '✅ آموزش با موفقیت حذف شد.');
    }
}