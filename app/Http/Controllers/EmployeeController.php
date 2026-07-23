<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Factory;
use App\Models\Department;
use App\Models\Position;
use App\Models\Level;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    /**
     * نمایش لیست پرسنل
     */
    public function index(Request $request)
    {
        $query = Employee::with(['factory', 'department', 'subDepartment', 'position', 'currentLevel']);
        
        // فیلتر بر اساس کارخانه
        if ($request->filled('factory_id')) {
            $query->where('factory_id', $request->factory_id);
        }
        
        // فیلتر بر اساس بخش
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }
        
        // فیلتر بر اساس زیربخش
        if ($request->filled('sub_department_id')) {
            $query->where('sub_department_id', $request->sub_department_id);
        }
        
        // فیلتر بر اساس سطح
        if ($request->filled('level_id')) {
            $query->where('current_level_id', $request->level_id);
        }
        
        // فیلتر بر اساس ستاره
        if ($request->filled('total_stars')) {
            $query->where('total_stars', $request->total_stars);
        }
        
        // فیلتر بر اساس سمت
        if ($request->filled('position_id')) {
            $query->where('position_id', $request->position_id);
        }
        
        // جستجوی متن آزاد
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('personnel_code', 'like', "%{$search}%");
            });
        }
        
        $employees = $query->paginate(20);
        
        // داده‌های مورد نیاز برای فیلترها
        $factories = Factory::where('is_active', true)->get();
        $departments = Department::whereNull('parent_id')->where('is_active', true)->get();
        $positions = Position::where('is_active', true)->get();
        $levels = Level::all();
        
        return view('employees.index', compact('employees', 'factories', 'departments', 'positions', 'levels'));
    }

    /**
     * نمایش فرم ثبت پرسنل جدید
     */
    public function create()
    {
        $factories = Factory::where('is_active', true)->get();
        $departments = Department::whereNull('parent_id')->where('is_active', true)->get();
        $positions = Position::where('is_active', true)->get();
        $levels = Level::all();
        
        return view('employees.create', compact('factories', 'departments', 'positions', 'levels'));
    }

    /**
     * ذخیره پرسنل جدید
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'personnel_code' => 'required|unique:employees',
            'national_code' => 'nullable|unique:employees',
            'factory_id' => 'required|exists:factories,id',
            'department_id' => 'required|exists:departments,id',
            'sub_department_id' => 'nullable|exists:departments,id',
            'position_id' => 'required|exists:positions,id',
            'current_level_id' => 'required|exists:levels,id',
            'join_date' => 'required|date',
            'email' => 'nullable|email|unique:employees',
            'phone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        
        $employee = new Employee();
        $employee->fill($validated);
        
        // پردازش عکس
        if ($request->hasFile('photo')) {
            $image = $request->file('photo');
            $filename = time() . '_' . $employee->personnel_code . '.' . $image->getClientOriginalExtension();
            $path = $image->storeAs('employees/photos', $filename, 'public');
            $employee->photo_path = $path;
        }
        
        $employee->save();
        
        return redirect()->route('employees.index')
            ->with('success', 'پرسنل با موفقیت ثبت شد.');
    }

    /**
     * نمایش جزئیات پرسنل
     */
    public function show(Employee $employee)
    {
        $employee->load(['factory', 'department', 'subDepartment', 'position', 'currentLevel', 'completedTrainings.training']);
        
        // محاسبه آموزش‌های مورد نیاز (برای فاز بعد)
        $requiredTrainings = collect(); // موقتاً خالی
        
        return view('employees.show', compact('employee', 'requiredTrainings'));
    }

    /**
     * نمایش فرم ویرایش پرسنل
     */
    public function edit(Employee $employee)
    {
        $factories = Factory::where('is_active', true)->get();
        $departments = Department::whereNull('parent_id')->where('is_active', true)->get();
        $subDepartments = Department::where('parent_id', $employee->department_id)->where('is_active', true)->get();
        $positions = Position::where('is_active', true)->get();
        $levels = Level::all();
        
        return view('employees.edit', compact('employee', 'factories', 'departments', 'subDepartments', 'positions', 'levels'));
    }

    /**
     * بروزرسانی پرسنل
     */
    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'personnel_code' => 'required|unique:employees,personnel_code,' . $employee->id,
            'national_code' => 'nullable|unique:employees,national_code,' . $employee->id,
            'factory_id' => 'required|exists:factories,id',
            'department_id' => 'required|exists:departments,id',
            'sub_department_id' => 'nullable|exists:departments,id',
            'position_id' => 'required|exists:positions,id',
            'current_level_id' => 'required|exists:levels,id',
            'join_date' => 'required|date',
            'email' => 'nullable|email|unique:employees,email,' . $employee->id,
            'phone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        
        $employee->fill($validated);
        
        // پردازش عکس جدید
        if ($request->hasFile('photo')) {
            // حذف عکس قبلی
            if ($employee->photo_path) {
                Storage::disk('public')->delete($employee->photo_path);
            }
            
            $image = $request->file('photo');
            $filename = time() . '_' . $employee->personnel_code . '.' . $image->getClientOriginalExtension();
            $path = $image->storeAs('employees/photos', $filename, 'public');
            $employee->photo_path = $path;
        }
        
        $employee->save();
        
        return redirect()->route('employees.index')
            ->with('success', 'پرسنل با موفقیت بروزرسانی شد.');
    }

    /**
     * حذف پرسنل
     */
    public function destroy(Employee $employee)
    {
        // حذف عکس
        if ($employee->photo_path) {
            Storage::disk('public')->delete($employee->photo_path);
        }
        
        $employee->delete();
        
        return redirect()->route('employees.index')
            ->with('success', 'پرسنل با موفقیت حذف شد.');
    }
    
    /**
     * دریافت زیربخش‌ها (برای AJAX)
     */
    public function getSubDepartments($departmentId)
    {
        $subDepartments = Department::where('parent_id', $departmentId)
            ->where('is_active', true)
            ->get();
        
        return response()->json($subDepartments);
    }
}