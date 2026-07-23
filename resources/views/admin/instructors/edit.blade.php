<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ویرایش استاد</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Vazir&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-green: #059669;
            --light-green: #d1fae5;
            --dark-green: #065f46;
            --text-dark: #1f2937;
            --text-light: #6b7280;
            --bg-light: #f9fafb;
        }

        * { font-family: 'Vazir', sans-serif; }

        body {
            background: linear-gradient(135deg, var(--dark-green) 0%, var(--primary-green) 100%);
            min-height: 100vh;
            padding: 2rem;
        }

        .data-card {
            background: white;
            border-radius: 24px;
            padding: 2rem;
            max-width: 1000px;
            margin: 0 auto;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .back-home {
            display: inline-block;
            background: white;
            color: var(--primary-green);
            border: 1px solid var(--primary-green);
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            text-decoration: none;
            margin-bottom: 1rem;
        }
        .back-home:hover { background: var(--light-green); }

        .form-header {
            border-bottom: 1px solid #f3f4f6;
            padding-bottom: 1rem;
            margin-bottom: 1.5rem;
        }
        .form-header h4 { margin: 0; font-weight: 700; color: var(--text-dark); }
        .form-header p { margin: 0.3rem 0 0 0; font-size: 0.85rem; color: var(--text-light); }

        .form-label { font-weight: 600; color: var(--text-dark); font-size: 0.85rem; margin-bottom: 0.4rem; display: block; }
        .form-control, .form-select {
            width: 100%;
            padding: 0.6rem 0.8rem;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
        }
        .form-control:focus, .form-select:focus { border-color: var(--primary-green); outline: none; }

        .btn-save { background: var(--primary-green); color: white; border: none; padding: 0.6rem 1.5rem; border-radius: 10px; font-weight: 600; cursor: pointer; }
        .btn-save:hover { background: var(--dark-green); }
        .btn-cancel { background: white; color: var(--text-dark); border: 1px solid #e5e7eb; padding: 0.6rem 1.5rem; border-radius: 10px; font-weight: 600; text-decoration: none; }
        .btn-cancel:hover { background: #f3f4f6; }
        .btn-delete { background: #ef4444; color: white; border: none; padding: 0.6rem 1.5rem; border-radius: 10px; font-weight: 600; cursor: pointer; }
        .btn-delete:hover { background: #dc2626; }

        .photo-preview { width: 150px; height: 150px; border-radius: 16px; border: 2px solid var(--light-green); display: flex; align-items: center; justify-content: center; background: var(--bg-light); overflow: hidden; margin-bottom: 1rem; }
        .photo-preview img { width: 100%; height: 100%; object-fit: cover; }
        .required-star { color: #ef4444; margin-right: 3px; }
        .row-custom { margin-bottom: 1rem; }
        .section-title { font-weight: 700; color: var(--text-dark); font-size: 0.9rem; margin: 1rem 0 0.8rem 0; padding-bottom: 0.4rem; border-bottom: 1px solid #e5e7eb; }
        .info-badge { background: var(--light-green); color: var(--primary-green); padding: 0.3rem 0.8rem; border-radius: 10px; font-size: 0.75rem; font-weight: 600; display: inline-block; }
        .button-group { display: flex; justify-content: center; gap: 1rem; margin-top: 2rem; flex-wrap: wrap; }
    </style>
</head>
<body>

<div class="data-card">
    <a href="{{ route('admin.dashboard') }}" class="back-home">
        <i class="fas fa-arrow-right ml-1"></i> بازگشت به داشبورد
    </a>

    <div class="form-header">
        <h4><i class="fas fa-user-edit ml-2" style="color: var(--primary-green);"></i> ویرایش استاد</h4>
        <p>در حال ویرایش اطلاعات <strong>{{ $instructor->full_name }}</strong> با کد <strong>{{ $instructor->code }}</strong></p>
    </div>

    <form action="{{ route('admin.instructors.update', $instructor) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="row">
            <div class="col-md-8">
                <div class="row">
                    <div class="col-md-6"><div class="row-custom"><label class="form-label">نام <span class="required-star">*</span></label><input type="text" name="first_name" class="form-control" value="{{ old('first_name', $instructor->first_name) }}" required></div></div>
                    <div class="col-md-6"><div class="row-custom"><label class="form-label">نام خانوادگی <span class="required-star">*</span></label><input type="text" name="last_name" class="form-control" value="{{ old('last_name', $instructor->last_name) }}" required></div></div>
                </div>

                <div class="row">
                    <div class="col-md-6"><div class="row-custom"><label class="form-label">کد استاد <span class="required-star">*</span></label><input type="text" name="code" class="form-control" value="{{ old('code', $instructor->code) }}" required></div></div>
                    <div class="col-md-6"><div class="row-custom"><label class="form-label">وضعیت</label><select name="is_active" class="form-select"><option value="1" {{ old('is_active', $instructor->is_active) == 1 ? 'selected' : '' }}>فعال</option><option value="0" {{ old('is_active', $instructor->is_active) == 0 ? 'selected' : '' }}>غیرفعال</option></select></div></div>
                </div>

                <div class="row">
                    <div class="col-md-6"><div class="row-custom"><label class="form-label">ایمیل</label><input type="email" name="email" class="form-control" value="{{ old('email', $instructor->email) }}"></div></div>
                    <div class="col-md-6"><div class="row-custom"><label class="form-label">تلفن</label><input type="text" name="phone" class="form-control" value="{{ old('phone', $instructor->phone) }}"></div></div>
                </div>

                <div class="row-custom">
                    <label class="form-label">توضیحات</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $instructor->description) }}</textarea>
                </div>

                <div class="row-custom">
                    <div class="info-badge"><i class="fas fa-star ml-1"></i> میانگین نمره فعلی: {{ number_format($instructor->avg_rating, 2) }}</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="text-center">
                    <label class="form-label">عکس استاد</label>
                    <div class="photo-preview mx-auto" id="photoPreview">
                        @if($instructor->photo_path) <img src="{{ $instructor->photo_url }}" alt="عکس استاد"> @else <i class="fas fa-camera fa-3x" style="color: var(--text-light);"></i> @endif
                    </div>
                    <input type="file" name="photo" class="form-control" id="photoInput" accept="image/jpeg,image/png,image/jpg">
                    <small class="text-muted d-block mt-2">فرمت‌های مجاز: JPG, PNG | حداکثر 2 مگابایت</small>
                    <small class="text-muted d-block">در صورت عدم انتخاب، عکس قبلی حفظ می‌شود.</small>
                </div>
            </div>
        </div>

        <div class="section-title"><i class="fas fa-building ml-2" style="color: var(--primary-green);"></i> بخش‌های تدریس (اختیاری)</div>
        <div class="row g-3 mb-3">
            @foreach($departments as $department)
            <div class="col-md-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="department_ids[]" value="{{ $department->id }}" id="dept_{{ $department->id }}" {{ $instructor->departments->contains('id', $department->id) ? 'checked' : '' }}>
                    <label class="form-check-label" for="dept_{{ $department->id }}"><span style="display: inline-block; width: 12px; height: 12px; background-color: {{ $department->color_code }}; border-radius: 3px;"></span> {{ $department->name }}</label>
                </div>
            </div>
            @endforeach
        </div>

        <div class="section-title"><i class="fas fa-graduation-cap ml-2" style="color: var(--primary-green);"></i> دوره‌های آموزشی تدریس (اختیاری)</div>
        <div class="row g-3 mb-3">
            @foreach($trainings as $training)
            <div class="col-md-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="training_ids[]" value="{{ $training->id }}" id="training_{{ $training->id }}" {{ $instructor->trainings->contains('id', $training->id) ? 'checked' : '' }}>
                    <label class="form-check-label" for="training_{{ $training->id }}">{{ $training->code }} - {{ $training->title }}</label>
                </div>
            </div>
            @endforeach
        </div>

        <div class="button-group">
            <button type="submit" class="btn-save"><i class="fas fa-save ml-1"></i> بروزرسانی اطلاعات</button>
            <a href="{{ route('admin.instructors.index') }}" class="btn-cancel"><i class="fas fa-times ml-1"></i> انصراف</a>
            <button type="button" class="btn-delete" onclick="confirmDelete()"><i class="fas fa-trash ml-1"></i> حذف استاد</button>
        </div>
    </form>

    <form id="delete-form" action="{{ route('admin.instructors.destroy', $instructor) }}" method="POST" style="display: none;">@csrf @method('DELETE')</form>
</div>

<script>
    document.getElementById('photoInput')?.addEventListener('change', function(e) {
        let file = e.target.files[0];
        if(file) {
            let reader = new FileReader();
            reader.onload = function(event) {
                document.getElementById('photoPreview').innerHTML = `<img src="${event.target.result}" alt="پیش‌نمایش">`;
            }
            reader.readAsDataURL(file);
        }
    });
    function confirmDelete() { if(confirm('آیا از حذف این استاد اطمینان دارید؟')) document.getElementById('delete-form').submit(); }
</script>
</body>
</html>