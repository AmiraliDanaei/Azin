<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Instructor;
use App\Models\Department;
use App\Models\Training;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InstructorController extends Controller
{
    /**
     * نمایش لیست اساتید
     */
    public function index(Request $request)
    {
        $query = Instructor::with('departments');
        
        // جستجوی متن آزاد
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }
        
        // فیلتر بر اساس بخش
        if ($request->filled('department_id')) {
            $query->whereHas('departments', function($q) use ($request) {
                $q->where('department_id', $request->department_id);
            });
        }
        
        // فیلتر بر اساس وضعیت
        if ($request->filled('status')) {
            $query->where('is_active', $request->status == 'active');
        }
        
        $instructors = $query->paginate(15);
        
        $departments = Department::whereNull('parent_id')->where('is_active', true)->get();
        
        return view('admin.instructors.index', compact('instructors', 'departments'));
    }

    /**
     * نمایش فرم ثبت استاد جدید
     */
    public function create()
    {
        $departments = Department::whereNull('parent_id')->where('is_active', true)->get();
        $trainings = Training::where('is_active', true)->get();
        
        return view('admin.instructors.create', compact('departments', 'trainings'));
    }

    /**
     * ذخیره استاد جدید
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'code' => 'required|unique:instructors',
            'email' => 'nullable|email|unique:instructors',
            'phone' => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'department_ids' => 'nullable|array',
            'department_ids.*' => 'exists:departments,id',
            'training_ids' => 'nullable|array',
            'training_ids.*' => 'exists:trainings,id',
            'is_active' => 'boolean',
        ]);
        
        $instructor = new Instructor();
        $instructor->fill($validated);
        $instructor->is_active = $request->boolean('is_active', true);
        
        // ========== پردازش عکس (روش move) ==========
        if ($request->hasFile('photo')) {
            $image = $request->file('photo');
            $extension = $image->getClientOriginalExtension();
            $filename = $instructor->code . '.' . $extension;
            
            $destinationPath = public_path('uploads/instructors/photos');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            
            $image->move($destinationPath, $filename);
            $instructor->photo_path = 'uploads/instructors/photos/' . $filename;
        }
        // ========== پایان پردازش عکس ==========
        
        $instructor->save();
        
        // ذخیره بخش‌های تدریس
        if ($request->has('department_ids')) {
            $instructor->departments()->sync($request->department_ids);
        }
        
        // ذخیره دوره‌های تدریس
        if ($request->has('training_ids')) {
            $instructor->trainings()->sync($request->training_ids);
        }
        
        return redirect()->route('admin.instructors.index')
            ->with('success', 'استاد با موفقیت ثبت شد.');
    }

    /**
     * نمایش جزئیات استاد
     */
    public function show(Instructor $instructor)
    {
        $instructor->load(['departments', 'trainings', 'ratings.training']);
        
        // محاسبه میانگین نمرات
        $avgRating = $instructor->ratings()->avg('score') ?? 0;
        $instructor->avg_rating = round($avgRating, 2);
        $instructor->saveQuietly();
        
        return view('admin.instructors.show', compact('instructor'));
    }

    /**
     * نمایش فرم ویرایش استاد
     */
    public function edit(Instructor $instructor)
    {
        $departments = Department::whereNull('parent_id')->where('is_active', true)->get();
        $trainings = Training::where('is_active', true)->get();
        
        $instructor->load('departments', 'trainings');
        
        return view('admin.instructors.edit', compact('instructor', 'departments', 'trainings'));
    }

    /**
     * بروزرسانی استاد
     */
    public function update(Request $request, Instructor $instructor)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'code' => 'required|unique:instructors,code,' . $instructor->id,
            'email' => 'nullable|email|unique:instructors,email,' . $instructor->id,
            'phone' => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'department_ids' => 'nullable|array',
            'department_ids.*' => 'exists:departments,id',
            'training_ids' => 'nullable|array',
            'training_ids.*' => 'exists:trainings,id',
            'is_active' => 'boolean',
        ]);
        
        $instructor->fill($validated);
        $instructor->is_active = $request->boolean('is_active', true);
        
        // ========== پردازش عکس جدید (روش move) ==========
        if ($request->hasFile('photo')) {
            if ($instructor->photo_path && file_exists(public_path($instructor->photo_path))) {
                unlink(public_path($instructor->photo_path));
            }
            
            $image = $request->file('photo');
            $extension = $image->getClientOriginalExtension();
            $filename = $instructor->code . '.' . $extension;
            
            $destinationPath = public_path('uploads/instructors/photos');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            
            $image->move($destinationPath, $filename);
            $instructor->photo_path = 'uploads/instructors/photos/' . $filename;
        }
        // ========== پایان پردازش عکس ==========
        
        $instructor->save();
        
        // بروزرسانی بخش‌های تدریس
        if ($request->has('department_ids')) {
            $instructor->departments()->sync($request->department_ids);
        } else {
            $instructor->departments()->sync([]);
        }
        
        // بروزرسانی دوره‌های تدریس
        if ($request->has('training_ids')) {
            $instructor->trainings()->sync($request->training_ids);
        } else {
            $instructor->trainings()->sync([]);
        }
        
        return redirect()->route('admin.instructors.index')
            ->with('success', 'استاد با موفقیت بروزرسانی شد.');
    }

    /**
     * حذف استاد
     */
    public function destroy(Instructor $instructor)
    {
        if ($instructor->photo_path && file_exists(public_path($instructor->photo_path))) {
            unlink(public_path($instructor->photo_path));
        }
        
        $instructor->delete();
        
        return redirect()->route('admin.instructors.index')
            ->with('success', 'استاد با موفقیت حذف شد.');
    }
    
    /**
     * نمایش فرم ثبت نمره برای استاد
     */
    public function ratingForm(Instructor $instructor)
    {
        $trainings = Training::where('is_active', true)->get();
        
        return view('admin.instructors.rating', compact('instructor', 'trainings'));
    }
    
    /**
     * ثبت نمره برای استاد
     */
    public function storeRating(Request $request, Instructor $instructor)
    {
        $validated = $request->validate([
            'training_id' => 'required|exists:trainings,id',
            'score' => 'required|integer|min:0|max:20',
            'rated_date' => 'required|date',
            'comment' => 'nullable|string',
        ]);
        
        $instructor->ratings()->create([
            'training_id' => $validated['training_id'],
            'score' => $validated['score'],
            'rated_date' => $validated['rated_date'],
            'comment' => $validated['comment'],
        ]);
        
        // بروزرسانی میانگین نمره
        $instructor->updateAvgRating();
        
        return redirect()->route('admin.instructors.show', $instructor)
            ->with('success', 'نمره استاد با موفقیت ثبت شد.');
    }
    
    /**
     * بروزرسانی نمره استاد با Ajax
     */
    public function updateRating(Request $request, $ratingId)
    {
        $rating = \App\Models\InstructorRating::findOrFail($ratingId);
        
        $request->validate([
            'score' => 'required|integer|min:0|max:20',
            'rated_date' => 'required|date',
            'comment' => 'nullable|string',
        ]);
        
        $rating->update([
            'score' => $request->score,
            'rated_date' => $request->rated_date,
            'comment' => $request->comment,
        ]);
        
        // بروزرسانی میانگین نمره استاد
        $rating->instructor->updateAvgRating();
        
        return response()->json([
            'success' => true,
            'message' => 'نمره با موفقیت بروزرسانی شد.',
            'new_score' => $rating->score,
            'new_avg' => number_format($rating->instructor->avg_rating, 1),
            'new_badge_class' => $rating->score >= 15 ? 'score-badge-high' : ($rating->score >= 10 ? 'score-badge-medium' : 'score-badge-low')
        ]);
    }
}