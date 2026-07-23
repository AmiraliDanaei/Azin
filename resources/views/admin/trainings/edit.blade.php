<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ویرایش آموزش</title>
    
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

        .alert-success, .alert-error {
            border-radius: 12px;
            padding: 0.8rem 1rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .alert-success { background: #d1fae5; color: var(--primary-green); border-right: 3px solid var(--primary-green); }
        .alert-error { background: #fee2e2; color: #dc2626; border-right: 3px solid #dc2626; }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            border-bottom: 2px solid var(--light-green);
            padding-bottom: 1rem;
            flex-wrap: wrap;
        }
        .header-section h2 { color: var(--dark-green); font-weight: 700; margin: 0; }
        .header-section p { color: var(--text-light); font-size: 0.85rem; margin-top: 0.3rem; }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
            background: var(--bg-light);
            padding: 1rem 1.5rem;
            border-radius: 16px;
        }
        .detail-item { display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 0; }
        .detail-label { font-weight: 600; color: var(--text-dark); font-size: 0.8rem; }
        .detail-value { color: var(--primary-green); font-weight: 700; font-size: 0.9rem; }

        .form-group { margin-bottom: 1.5rem; }
        .form-group label { font-weight: 600; color: var(--text-dark); font-size: 0.85rem; margin-bottom: 0.4rem; display: block; }
        .form-control, .form-select {
            width: 100%;
            padding: 0.6rem 0.8rem;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            font-size: 0.85rem;
        }
        .form-control:focus, .form-select:focus { border-color: var(--primary-green); outline: none; }

        .row-custom { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem; }

        .btn-submit {
            background: var(--primary-green);
            color: white;
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            margin-left: 1rem;
            cursor: pointer;
        }
        .btn-submit:hover { background: var(--dark-green); }

        .btn-cancel {
            background: white;
            color: var(--text-dark);
            border: 1px solid #e5e7eb;
            padding: 0.8rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-cancel:hover { background: #f3f4f6; }

        .btn-delete {
            background: #ef4444;
            color: white;
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-delete:hover { background: #dc2626; }

        .button-group { display: flex; justify-content: center; gap: 1rem; margin-top: 2rem; }
        .status-badge { background: var(--light-green); color: var(--primary-green); padding: 0.2rem 0.6rem; border-radius: 12px; font-size: 0.7rem; font-weight: 600; }
        .help-text { font-size: 0.7rem; color: var(--text-light); margin-top: 0.3rem; }
        .section-title { font-weight: 700; color: var(--text-dark); font-size: 0.9rem; margin: 1rem 0 0.8rem 0; padding-bottom: 0.4rem; border-bottom: 1px solid #e5e7eb; }

        select[multiple] {
            min-height: 200px;
            padding: 0.5rem;
        }
        select[multiple] option {
            padding: 0.4rem 0.6rem;
            border-radius: 4px;
            margin-bottom: 1px;
        }
        select[multiple] option:hover {
            background: var(--light-green);
        }
        select[multiple] option:checked {
            background: var(--primary-green);
            color: white;
        }
    </style>
</head>
<body>

<div class="data-card">
    <a href="{{ route('admin.dashboard') }}" class="back-home">
        <i class="fas fa-arrow-right ml-1"></i> بازگشت به داشبورد
    </a>

    @if(session('success'))
    <div class="alert-success" id="alertMessage">
        <span><i class="fas fa-check-circle ml-1"></i> {{ session('success') }}</span>
        <span class="close-btn" onclick="document.getElementById('alertMessage').style.display='none'">&times;</span>
    </div>
    @endif

    @if($errors->any())
    <div class="alert-error" id="alertMessage">
        <span><i class="fas fa-exclamation-triangle ml-1"></i> {{ $errors->first() }}</span>
        <span class="close-btn" onclick="document.getElementById('alertMessage').style.display='none'">&times;</span>
    </div>
    @endif

    <div class="header-section">
        <div>
            <h2><i class="fas fa-edit ml-2" style="color: var(--primary-green);"></i> ویرایش آموزش</h2>
            <p>در حال ویرایش آموزش <strong>{{ $training->code }} - {{ $training->title }}</strong></p>
        </div>
    </div>

    <div class="details-grid">
        <div class="detail-item"><span class="detail-label">کد آموزش :</span><span class="detail-value">{{ $training->code }}</span></div>
        <div class="detail-item"><span class="detail-label">تاریخ ایجاد :</span><span class="detail-value">{{ $training->created_at->format('Y/m/d') }}</span></div>
        <div class="detail-item"><span class="detail-label">وضعیت :</span><span class="detail-value"><span class="status-badge">{{ $training->is_active ? 'فعال' : 'غیرفعال' }}</span></span></div>
        <div class="detail-item"><span class="detail-label">تعداد ثبت نام :</span><span class="detail-value">{{ $training->employees->count() }} نفر</span></div>
    </div>

    <form action="{{ route('admin.trainings.update', $training) }}" method="POST">
        @csrf @method('PUT')

        <div class="row-custom">
            <div class="form-group">
                <label>عنوان آموزش <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $training->title) }}" required>
            </div>
            <div class="form-group">
                <label>کد آموزش <span class="text-danger">*</span></label>
                <input type="text" name="code" class="form-control" value="{{ old('code', $training->code) }}" required>
            </div>
        </div>

        <div class="form-group">
            <label>توضیحات</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description', $training->description) }}</textarea>
        </div>

        <div class="row-custom">
            <div class="form-group">
                <label>تاریخ شروع (شمسی)</label>
                <input type="text" name="start_date" class="form-control" value="{{ old('start_date', $training->start_date) }}" placeholder="مثال: 1404/01/15">
            </div>
            <div class="form-group">
                <label>تاریخ پایان (شمسی)</label>
                <input type="text" name="end_date" class="form-control" value="{{ old('end_date', $training->end_date) }}" placeholder="مثال: 1404/03/20">
            </div>
        </div>

        <div class="row-custom">
            <div class="form-group">
                <label>مدت زمان (ساعت) <span class="text-danger">*</span></label>
                <input type="number" name="duration_hours" class="form-control" value="{{ old('duration_hours', $training->duration_hours) }}" min="1" required>
            </div>
            <div class="form-group">
                <label>نمره قبولی <span class="text-danger">*</span></label>
                <input type="number" name="pass_score" class="form-control" value="{{ old('pass_score', $training->pass_score) }}" min="0" max="100" required>
            </div>
        </div>

        <div class="section-title">اختصاص به بخش خاص (اختیاری)</div>
        <div class="form-group">
            <select name="department_id" class="form-select">
                <option value="">بدون اختصاص (عمومی)</option>
                @foreach($departments as $department)
                    <option value="{{ $department->id }}" {{ old('department_id', $training->department_id) == $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- ========== اختصاص به سمت‌ها (چند انتخابی) ========== -->
        <div class="section-title">اختصاص به سمت‌ها (اختیاری - چند انتخابی)</div>
        <div class="form-group">
            <label>اختصاص به سمت‌ها</label>
            <select name="position_ids[]" class="form-select" multiple style="min-height: 200px;">
                @foreach($positions as $position)
                    <option value="{{ $position->id }}" 
                        {{ in_array($position->id, $selectedPositionIds ?? []) ? 'selected' : '' }}>
                        {{ $position->title }} ({{ $position->code }})
                    </option>
                @endforeach
            </select>
            <div class="help-text">
                <i class="fas fa-info-circle ml-1"></i>
                با نگه داشتن کلید <strong>Ctrl</strong> (ویندوز) یا <strong>Cmd</strong> (مک) می‌توانید چند سمت انتخاب کنید.
                <br>
                <span class="text-muted">اگر هیچ سمتی انتخاب نشود، آموزش عمومی محسوب می‌شود.</span>
            </div>
        </div>
        <!-- ============================================================ -->

        <div class="section-title">اختصاص به سطح مهارتی خاص (اختیاری)</div>
        <div class="form-group">
            <select name="level_id" class="form-select">
                <option value="">بدون اختصاص (عمومی)</option>
                @foreach($levels as $level)
                    <option value="{{ $level->id }}" {{ old('level_id', $training->level_id) == $level->id ? 'selected' : '' }}>{{ $level->title }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>وضعیت</label>
            <select name="is_active" class="form-select">
                <option value="1" {{ old('is_active', $training->is_active) == 1 ? 'selected' : '' }}>فعال</option>
                <option value="0" {{ old('is_active', $training->is_active) == 0 ? 'selected' : '' }}>غیرفعال</option>
            </select>
        </div>

        <!-- انتخاب استاد(ها) -->
        <div class="form-group">
            <label>استاد(های) این دوره</label>
            <select name="instructor_ids[]" class="form-select" multiple style="min-height: 120px;">
                <option value="">انتخاب کنید...</option>
                @foreach($instructors as $instructor)
                    <option value="{{ $instructor->id }}" {{ in_array($instructor->id, $training->instructors->pluck('id')->toArray()) ? 'selected' : '' }}>
                        {{ $instructor->full_name }} ({{ $instructor->code }})
                    </option>
                @endforeach
            </select>
            <div class="help-text">با نگه داشتن کلید Ctrl می‌توانید چند استاد انتخاب کنید</div>
        </div>

        <div class="button-group">
            <button type="submit" class="btn-submit"><i class="fas fa-save ml-1"></i> بروزرسانی</button>
            <a href="{{ route('admin.trainings.index') }}" class="btn-cancel"><i class="fas fa-times ml-1"></i> انصراف</a>
            <button type="button" class="btn-delete" onclick="confirmDelete()"><i class="fas fa-trash ml-1"></i> حذف</button>
        </div>
    </form>

    <form id="delete-form" action="{{ route('admin.trainings.destroy', $training) }}" method="POST" style="display: none;">
        @csrf @method('DELETE')
    </form>
</div>

<script>
    setTimeout(() => { let a = document.getElementById('alertMessage'); if(a){ a.style.opacity = '0'; setTimeout(() => a.remove(), 500); } }, 3000);
    function confirmDelete() { if(confirm('آیا از حذف این آموزش اطمینان دارید؟')) document.getElementById('delete-form').submit(); }
</script>
</body>
</html>