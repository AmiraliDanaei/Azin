<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Factory;
use App\Models\Department;
use App\Models\Position;
use App\Models\Level;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::with([
            'factory', 
            'department', 
            'subDepartment', 
            'position', 
            'currentLevel',
            'positionCoverages'
        ]);
        
        if ($request->filled('factory_id')) {
            $query->where('factory_id', $request->factory_id);
        }
        
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }
        
        if ($request->filled('sub_department_id')) {
            $query->where('sub_department_id', $request->sub_department_id);
        }
        
        if ($request->filled('level_id')) {
            $query->where('current_level_id', $request->level_id);
        }
        
        if ($request->filled('total_stars')) {
            $query->where('total_stars', $request->total_stars);
        }
        
        if ($request->filled('position_id')) {
            $query->where('position_id', $request->position_id);
        }
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('personnel_code', 'like', "%{$search}%");
            });
        }
        
        $employees = $query->paginate(15);
        
        $factories = Factory::where('is_active', true)->get();
        $departments = Department::whereNull('parent_id')->where('is_active', true)->get();
        $positions = Position::where('is_active', true)->get();
        $levels = Level::all();
        
        return view('admin.employees.index', compact('employees', 'factories', 'departments', 'positions', 'levels'));
    }

    public function create()
    {
        $factories = Factory::where('is_active', true)->get();
        $departments = Department::whereNull('parent_id')->where('is_active', true)->get();
        $positions = Position::where('is_active', true)->get();
        $levels = Level::all();
        
        return view('admin.employees.create', compact('factories', 'departments', 'positions', 'levels'));
    }

    public function store(Request $request)
    {
        try {
            Log::info('Store Employee Request:', $request->all());
            
            $validated = $request->validate([
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'personnel_code' => 'required|unique:employees',
                'national_code' => 'nullable|unique:employees',
                'factory_id' => 'required|exists:factories,id',
                'department_id' => 'required|exists:departments,id',
                'sub_department_id' => 'nullable|exists:departments,id',
                'current_level_id' => 'nullable|exists:levels,id',
                'join_date' => 'required|date',
                'email' => 'nullable|email|unique:employees',
                'phone' => 'nullable|string|max:20',
                'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:3072',
                'is_multi_position' => 'nullable|boolean',
                'total_stars' => 'nullable|integer|min:1|max:6',
            ]);

            // اعتبارسنجی سمت اصلی
            if (!$request->filled('position_id')) {
                return back()->withErrors(['position_id' => 'لطفاً سمت اصلی را انتخاب کنید.'])->withInput();
            }

            $employee = new Employee();
            $employee->first_name = $request->first_name;
            $employee->last_name = $request->last_name;
            $employee->personnel_code = $request->personnel_code;
            $employee->national_code = $request->national_code;
            $employee->factory_id = $request->factory_id;
            $employee->department_id = $request->department_id;
            $employee->sub_department_id = $request->sub_department_id;
            $employee->join_date = $request->join_date;
            $employee->email = $request->email;
            $employee->phone = $request->phone;
            $employee->position_id = $request->position_id; // سمت اصلی

            // ========== محاسبه ستاره‌ها ==========
            if ($request->has('total_stars') && !empty($request->total_stars)) {
                $employee->total_stars = (int)$request->total_stars;
                $employee->experience_stars = $employee->calculateExperienceStars();
                $employee->education_stars = max(1, $employee->total_stars - $employee->experience_stars);
                $employee->education_stars = min($employee->education_stars, 6);
                $employee->training_progress = ($employee->education_stars - 1) * 16;
                $employee->current_level_id = $this->getLevelIdByStars($employee->total_stars);
            } else {
                $employee->experience_stars = $employee->calculateExperienceStars();
                $employee->education_stars = 1;
                $employee->training_progress = 0;
                $total = 1 + $employee->education_stars + $employee->experience_stars;
                $employee->total_stars = min($total, 6);
                $employee->current_level_id = $this->getLevelIdByStars($employee->total_stars);
            }
            // ========== پایان محاسبه ستاره‌ها ==========

            // ========== سمت‌های اضافی ==========
            $extraPositions = [];
            if ($request->is_multi_position && $request->has('position_ids')) {
                $employee->is_multi_position = true;
                $extraPositions = $request->position_ids;
            } else {
                $employee->is_multi_position = false;
            }
            // ========== پایان سمت‌های اضافی ==========

            // ========== پردازش عکس ==========
            if ($request->hasFile('photo')) {
                $image = $request->file('photo');
                $extension = $image->getClientOriginalExtension();
                $filename = $request->personnel_code . '_' . time() . '.' . $extension;
                
                $destinationPath = public_path('uploads/employees/photos');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0777, true);
                }
                
                $image->move($destinationPath, $filename);
                $employee->photo_path = 'uploads/employees/photos/' . $filename;
            }
            // ========== پایان پردازش عکس ==========

            $employee->save();

            // ========== ثبت سمت‌های اضافی ==========
            if ($employee->is_multi_position && !empty($extraPositions)) {
                $positionData = [];
                foreach ($extraPositions as $positionId) {
                    $positionData[$positionId] = [
                        'is_primary' => false,
                        'assigned_date' => now(),
                    ];
                }
                $employee->positions()->sync($positionData);
            }
            // ========== پایان ثبت سمت‌های اضافی ==========

            // ========== بروزرسانی سطح بر اساس پوشش پست‌ها ==========
            $employee->refresh();
            $employee->updateLevelFromCoverages();
            // ========== پایان بروزرسانی سطح ==========

            return redirect()->route('admin.employees.index')
                ->with('success', '✅ پرسنل با موفقیت ثبت شد.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Store Error: ' . $e->getMessage());
            return back()->withErrors(['error' => '❌ خطا در ثبت اطلاعات: ' . $e->getMessage()])->withInput();
        }
    }

    public function show(Employee $employee)
    {
        $employee->load([
            'factory', 
            'department', 
            'subDepartment', 
            'position', 
            'currentLevel', 
            'completedTrainings',
            'positions',
            'positionCoverages.position'
        ]);
        
        $requiredTrainings = $employee->getRequiredTrainings();
        
        return view('admin.employees.show', compact('employee', 'requiredTrainings'));
    }

    public function edit(Employee $employee)
    {
        $factories = Factory::where('is_active', true)->get();
        $departments = Department::whereNull('parent_id')->where('is_active', true)->get();
        $subDepartments = Department::where('parent_id', $employee->department_id)->where('is_active', true)->get();
        $positions = Position::where('is_active', true)->get();
        $levels = Level::all();
        
        $employee->load('positions');
        
        return view('admin.employees.edit', compact('employee', 'factories', 'departments', 'subDepartments', 'positions', 'levels'));
    }

    public function update(Request $request, Employee $employee)
    {
        try {
            $validated = $request->validate([
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'personnel_code' => 'required|unique:employees,personnel_code,' . $employee->id,
                'national_code' => 'nullable|unique:employees,national_code,' . $employee->id,
                'factory_id' => 'required|exists:factories,id',
                'department_id' => 'required|exists:departments,id',
                'sub_department_id' => 'nullable|exists:departments,id',
                'current_level_id' => 'nullable|exists:levels,id',
                'join_date' => 'required|date',
                'email' => 'nullable|email|unique:employees,email,' . $employee->id,
                'phone' => 'nullable|string|max:20',
                'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:3072',
                'is_multi_position' => 'nullable|boolean',
                'total_stars' => 'nullable|integer|min:1|max:6',
            ]);

            // اعتبارسنجی سمت اصلی
            if (!$request->filled('position_id')) {
                return back()->withErrors(['position_id' => 'لطفاً سمت اصلی را انتخاب کنید.'])->withInput();
            }

            $employee->fill($validated);
            $employee->position_id = $request->position_id; // سمت اصلی

            // ========== ذخیره نظر سرپرست ==========
            if ($request->has('supervisor_feedback')) {
                $employee->supervisor_feedback = $request->supervisor_feedback;
            }
            // ========== پایان نظر سرپرست ==========

            // ========== بروزرسانی ستاره‌ها ==========
            if ($request->has('total_stars') && $request->total_stars !== null && $request->total_stars != '') {
                $employee->total_stars = (int)$request->total_stars;
                $newLevelId = $this->getLevelIdByStars($employee->total_stars);
                if ($newLevelId != $employee->current_level_id) {
                    $employee->current_level_id = $newLevelId;
                    $employee->last_level_upgrade_date = now();
                }
            } else {
                $employee->experience_stars = $employee->calculateExperienceStars();
                $total = 1 + $employee->education_stars + $employee->experience_stars;
                $employee->total_stars = min($total, 6);
                $employee->current_level_id = $this->getLevelIdByStars($employee->total_stars);
            }
            // ========== پایان بروزرسانی ستاره‌ها ==========

            // ========== سمت‌های اضافی ==========
            $extraPositions = [];
            if ($request->is_multi_position && $request->has('position_ids')) {
                $employee->is_multi_position = true;
                $extraPositions = $request->position_ids;
            } else {
                $employee->is_multi_position = false;
            }
            // ========== پایان سمت‌های اضافی ==========

            // ========== پردازش عکس ==========
            if ($request->hasFile('photo')) {
                if ($employee->photo_path && file_exists(public_path($employee->photo_path))) {
                    unlink(public_path($employee->photo_path));
                }
                
                $image = $request->file('photo');
                $extension = $image->getClientOriginalExtension();
                $filename = $employee->personnel_code . '_' . time() . '.' . $extension;
                
                $destinationPath = public_path('uploads/employees/photos');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0777, true);
                }
                
                $image->move($destinationPath, $filename);
                $employee->photo_path = 'uploads/employees/photos/' . $filename;
            }
            // ========== پایان پردازش عکس ==========

            $employee->save();

            // ========== بروزرسانی سمت‌های اضافی ==========
            if ($employee->is_multi_position && !empty($extraPositions)) {
                $positionData = [];
                foreach ($extraPositions as $positionId) {
                    $positionData[$positionId] = [
                        'is_primary' => false,
                        'assigned_date' => now(),
                    ];
                }
                $employee->positions()->sync($positionData);
            } else {
                $employee->positions()->detach();
            }
            // ========== پایان بروزرسانی سمت‌های اضافی ==========

            // ========== بروزرسانی سطح بر اساس پوشش پست‌ها ==========
            $employee->refresh();
            $employee->updateLevelFromCoverages();
            // ========== پایان بروزرسانی سطح ==========

            return redirect()->route('admin.employees.index')
                ->with('success', '✅ پرسنل با موفقیت بروزرسانی شد.');

        } catch (\Exception $e) {
            Log::error('Update Error: ' . $e->getMessage());
            return back()->withErrors(['error' => '❌ خطا در بروزرسانی: ' . $e->getMessage()])->withInput();
        }
    }

    public function destroy(Employee $employee)
    {
        try {
            if ($employee->photo_path && file_exists(public_path($employee->photo_path))) {
                unlink(public_path($employee->photo_path));
            }
            
            if (method_exists($employee, 'positions')) {
                $employee->positions()->detach();
            }
            
            if (method_exists($employee, 'positionCoverages')) {
                $employee->positionCoverages()->delete();
            }
            
            $employee->delete();
            
            return redirect()->route('admin.employees.index')
                ->with('success', '✅ پرسنل با موفقیت حذف شد.');
                
        } catch (\Exception $e) {
            Log::error('Destroy Error: ' . $e->getMessage());
            return back()->with('error', '❌ خطا در حذف پرسنل: ' . $e->getMessage());
        }
    }
    
    public function getSubDepartments($departmentId)
    {
        $subDepartments = Department::where('parent_id', $departmentId)
            ->where('is_active', true)
            ->get();
        
        return response()->json($subDepartments);
    }
    
    public function updateStars(Request $request, Employee $employee)
    {
        $request->validate([
            'education_stars' => 'nullable|integer|min:1|max:6',
            'experience_stars' => 'nullable|integer|min:0|max:5',
            'total_stars' => 'nullable|integer|min:1|max:6',
        ]);
        
        if ($request->has('education_stars')) {
            $employee->education_stars = $request->education_stars;
        }
        
        if ($request->has('experience_stars')) {
            $employee->experience_stars = $request->experience_stars;
        }
        
        if ($request->has('total_stars')) {
            $employee->total_stars = $request->total_stars;
            $newLevelId = $this->getLevelIdByStars($request->total_stars);
            if ($newLevelId != $employee->current_level_id) {
                $employee->current_level_id = $newLevelId;
                $employee->last_level_upgrade_date = now();
            }
        } else {
            $total = 1 + $employee->education_stars + $employee->experience_stars;
            $employee->total_stars = min($total, 6);
        }
        
        $employee->save();
        
        return redirect()->route('admin.employees.show', $employee)
            ->with('success', '✅ ستاره‌ها با موفقیت بروزرسانی شدند.');
    }
    
    private function getLevelIdByStars($stars): int
    {
        if ($stars >= 6) return 6;
        if ($stars >= 5) return 5;
        if ($stars >= 4) return 4;
        if ($stars >= 3) return 3;
        if ($stars >= 2) return 2;
        return 1;
    }

    // ============================================================
    // متدهای مدیریت توانایی پوشش پست‌ها (اصلاح‌شده با دیباگ)
    // ============================================================
    
    /**
     * نمایش صفحه مدیریت توانایی‌های پوشش پست برای یک کارمند
     * 
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function manageAbilities($id)
    {
        $employee = Employee::with(['positionCoverages.position', 'currentLevel'])->findOrFail($id);
        
        // ✅ همه سمت‌های فعال (بدون حذف سمت اصلی)
        $allPositions = Position::where('is_active', true)
            ->orderBy('title')
            ->get();
        
        // سمت‌هایی که فرد قبلاً برای پوشش انتخاب کرده
        $coveredPositionIds = $employee->positionCoverages->pluck('position_id')->toArray();
        
        return view('admin.employees.abilities', compact('employee', 'allPositions', 'coveredPositionIds'));
    }

    /**
     * بروزرسانی توانایی‌های پوشش پست برای یک کارمند (با دیباگ کامل)
     * 
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateAbilities(Request $request, $id)
    {
        try {
            $request->validate([
                'position_ids' => 'array',
                'position_ids.*' => 'exists:positions,id',
            ]);
            
            $employee = Employee::findOrFail($id);
            $positionIds = $request->position_ids ?? [];
            
            // ========== دیباگ مرحله 1 ==========
            Log::info('===== UPDATE ABILITIES START =====');
            Log::info('Employee ID: ' . $employee->id);
            Log::info('Employee Name: ' . $employee->first_name . ' ' . $employee->last_name);
            Log::info('Position IDs to save: ', $positionIds);
            Log::info('Current positionCoverages count before delete: ' . $employee->positionCoverages()->count());
            // =====================================
            
            // ❌ جلوگیری از انتخاب سمت اصلی به عنوان پوشش
            if (in_array($employee->position_id, $positionIds)) {
                return back()->withErrors(['position_ids' => '❌ سمت اصلی نمی‌تواند به عنوان پوشش انتخاب شود.'])->withInput();
            }
            
            // حذف توانایی‌های قبلی
            $employee->positionCoverages()->delete();
            
            // ========== دیباگ مرحله 2 ==========
            Log::info('After delete - positionCoverages count: ' . $employee->positionCoverages()->count());
            // =====================================
            
            // ثبت توانایی‌های جدید
            foreach ($positionIds as $positionId) {
                $employee->positionCoverages()->create([
                    'position_id' => $positionId,
                    'is_active' => true,
                    'assigned_date' => now(),
                ]);
            }
            
            // ========== دیباگ مرحله 3 ==========
            Log::info('After create - positionCoverages count: ' . $employee->positionCoverages()->count());
            $savedIds = $employee->positionCoverages()->pluck('position_id')->toArray();
            Log::info('Saved position IDs: ', $savedIds);
            // =====================================
            
            // ========== بروزرسانی سطح ==========
            $employee->refresh();
            $employee->updateLevelFromCoverages();
            // =====================================
            
            // ========== دیباگ مرحله 4 ==========
            $employee->refresh();
            Log::info('After updateLevelFromCoverages:');
            Log::info('  - current_level_id: ' . $employee->current_level_id);
            Log::info('  - coverage_level: ' . $employee->coverage_level);
            Log::info('  - level_color: ' . $employee->level_color);
            Log::info('  - positionCoverages count: ' . $employee->positionCoverages()->count());
            Log::info('===== UPDATE ABILITIES END =====');
            // =====================================
            
            return redirect()->route('admin.employees.show', $employee)
                ->with('success', '✅ توانایی پوشش پست‌ها با موفقیت بروزرسانی شد.');
                
        } catch (\Exception $e) {
            Log::error('Update Abilities Error: ' . $e->getMessage());
            return back()->withErrors(['error' => '❌ خطا در بروزرسانی توانایی‌ها: ' . $e->getMessage()]);
        }
    }
}