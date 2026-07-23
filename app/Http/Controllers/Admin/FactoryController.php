<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Factory;
use Illuminate\Http\Request;

class FactoryController extends Controller
{
    public function index()
    {
        $factories = Factory::orderBy('name')->paginate(15);
        return view('admin.factories.index', compact('factories'));
    }

    public function create()
    {
        return view('admin.factories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|unique:factories|max:50',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'is_active' => 'boolean',
        ]);

        Factory::create($validated);

        return redirect()->route('admin.factories.index')
            ->with('success', 'کارخانه با موفقیت ایجاد شد.');
    }

    public function edit(Factory $factory)
    {
        return view('admin.factories.edit', compact('factory'));
    }

    public function update(Request $request, Factory $factory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|unique:factories,code,' . $factory->id,
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'is_active' => 'boolean',
        ]);

        $factory->update($validated);

        return redirect()->route('admin.factories.index')
            ->with('success', 'کارخانه با موفقیت بروزرسانی شد.');
    }

    public function destroy(Employee $employee)
{
    try {
        // حذف عکس
        if ($employee->photo_path) {
            Storage::disk('public')->delete($employee->photo_path);
        }
        
        // حذف روابط چندسمتی
        if (method_exists($employee, 'positions')) {
            $employee->positions()->detach();
        }
        
        // حذف پرسنل
        $employee->delete();
        
        return redirect()->route('admin.employees.index')
            ->with('success', 'پرسنل با موفقیت حذف شد.');
            
    } catch (\Exception $e) {
        return back()->with('error', 'خطا در حذف: ' . $e->getMessage());
    }
}
}