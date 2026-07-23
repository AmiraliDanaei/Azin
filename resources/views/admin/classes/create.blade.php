<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ایجاد کلاس جدید</title>
    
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
            transition: all 0.2s;
        }

        .back-home:hover {
            background: var(--light-green);
            color: var(--dark-green);
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            border-bottom: 2px solid var(--light-green);
            padding-bottom: 1rem;
            flex-wrap: wrap;
        }

        .header-section h2 {
            color: var(--dark-green);
            font-weight: 700;
            margin: 0;
        }

        .header-section p {
            color: var(--text-light);
            font-size: 0.85rem;
            margin-top: 0.3rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            font-weight: 600;
            color: var(--text-dark);
            font-size: 0.85rem;
            margin-bottom: 0.4rem;
            display: block;
        }

        .form-control, .form-select {
            width: 100%;
            padding: 0.6rem 0.8rem;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            font-size: 0.85rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-green);
            outline: none;
        }

        .row-custom {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 1rem;
        }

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

        .btn-submit:hover {
            background: var(--dark-green);
        }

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

        .btn-cancel:hover {
            background: #f3f4f6;
        }

        .button-group {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 2rem;
        }

        .help-text {
            font-size: 0.7rem;
            color: var(--text-light);
            margin-top: 0.3rem;
        }

        .alert-custom {
            border-radius: 12px;
            padding: 0.8rem 1rem;
            margin-bottom: 1.5rem;
            border-right: 3px solid;
        }

        .alert-danger-custom {
            background: #fee2e2;
            color: #dc2626;
            border-right-color: #dc2626;
        }

        .alert-success-custom {
            background: #d1fae5;
            color: #059669;
            border-right-color: #059669;
        }
    </style>
</head>
<body>

<div class="data-card">
    <a href="{{ route('admin.dashboard') }}" class="back-home">
        <i class="fas fa-arrow-right ml-1"></i> بازگشت به داشبورد
    </a>

    @if($errors->any())
    <div class="alert-custom alert-danger-custom">
        <ul class="mb-0" style="margin-right: 1rem;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="header-section">
        <div>
            <h2><i class="fas fa-chalkboard ml-2" style="color: var(--primary-green);"></i> ایجاد کلاس جدید</h2>
            <p>اطلاعات کلاس آموزشی را وارد کنید</p>
        </div>
    </div>

    <form action="{{ route('admin.classes.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>دوره آموزشی <span class="text-danger">*</span></label>
            <select name="training_id" class="form-select" required>
                <option value="">انتخاب کنید...</option>
                @foreach($trainings as $training)
                    <option value="{{ $training->id }}" {{ old('training_id') == $training->id ? 'selected' : '' }}>
                        {{ $training->code }} - {{ $training->title }}
                    </option>
                @endforeach
            </select>
            <div class="help-text">دوره آموزشی که این کلاس برای آن برگزار می‌شود</div>
        </div>

        <div class="row-custom">
            <div class="form-group">
                <label>عنوان کلاس <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control" value="{{ old('title') }}" required placeholder="مثال: دوره مقدماتی پاییز 1404">
            </div>
            <div class="form-group">
                <label>کد کلاس <span class="text-danger">*</span></label>
                <input type="text" name="code" class="form-control" value="{{ old('code') }}" required placeholder="مثال: CLS-001">
                <div class="help-text">کد یکتا برای شناسایی کلاس</div>
            </div>
        </div>

        <!-- تاریخ‌ها به فرمت شمسی -->
        <div class="row-custom">
            <div class="form-group">
                <label>تاریخ شروع (شمسی) <span class="text-danger">*</span></label>
                <input type="text" name="start_date" class="form-control" value="{{ old('start_date') }}" required placeholder="مثال: 1404/01/15">
                <div class="help-text">فرمت: سال/ماه/روز (مثال: 1404/01/15)</div>
            </div>
            <div class="form-group">
                <label>تاریخ پایان (شمسی) <span class="text-danger">*</span></label>
                <input type="text" name="end_date" class="form-control" value="{{ old('end_date') }}" required placeholder="مثال: 1404/03/20">
                <div class="help-text">فرمت: سال/ماه/روز (مثال: 1404/03/20)</div>
            </div>
        </div>

        <!-- ========== تعداد جلسات و حداکثر غیبت مجاز ========== -->
        <div class="row-custom">
            <div class="form-group">
                <label>تعداد جلسات <span class="text-danger">*</span></label>
                <input type="number" name="total_sessions" class="form-control" value="{{ old('total_sessions', 10) }}" min="1" required>
                <div class="help-text">تعداد جلسات برگزاری این کلاس</div>
            </div>
            <div class="form-group">
                <label>حداکثر غیبت مجاز (اختیاری)</label>
                <input type="number" name="max_absence" class="form-control" value="{{ old('max_absence') }}" min="0" placeholder="خالی = بر اساس تعداد جلسات">
                <div class="help-text">
                    ⚠️ اگر خالی بگذارید، خودکار محاسبه می‌شود (هر ۱۰ جلسه = ۱ غیبت)<br>
                    ✅ اگر عدد وارد کنید، همان عدد به عنوان حداکثر غیبت مجاز در نظر گرفته می‌شود
                </div>
            </div>
        </div>
        <!-- ========== پایان بخش تعداد جلسات و غیبت ========== -->

        <div class="row-custom">
            <div class="form-group">
                <label>ظرفیت (اختیاری)</label>
                <input type="number" name="capacity" class="form-control" value="{{ old('capacity') }}" min="1" placeholder="نامحدود">
                <div class="help-text">حداکثر تعداد پذیرش (در صورت خالی بودن = نامحدود)</div>
            </div>
            <div class="form-group">
                <label>وضعیت کلاس</label>
                <select name="status" class="form-select">
                    <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>پیش‌نویس</option>
                    <option value="registering" {{ old('status') == 'registering' ? 'selected' : '' }}>در حال ثبت‌نام</option>
                    <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>در حال برگزاری</option>
                    <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>تمام شده</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>توضیحات (اختیاری)</label>
            <textarea name="description" class="form-control" rows="3" placeholder="توضیحات اضافی درباره کلاس...">{{ old('description') }}</textarea>
        </div>

        <div class="button-group">
            <button type="submit" class="btn-submit"><i class="fas fa-save ml-1"></i> ایجاد کلاس</button>
            <a href="{{ route('admin.classes.index') }}" class="btn-cancel"><i class="fas fa-times ml-1"></i> انصراف</a>
        </div>
    </form>
</div>

</body>
</html>