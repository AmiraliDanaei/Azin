<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>افزودن استاد جدید</title>
    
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
            max-width: 800px;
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

        .header-section h2 { color: var(--dark-green); font-weight: 700; margin-bottom: 0.5rem; }
        .header-section p { color: var(--text-light); font-size: 0.85rem; }

        .form-group { margin-bottom: 1.5rem; }
        .form-group label { font-weight: 600; display: block; margin-bottom: 0.4rem; }
        .form-control, .form-select {
            width: 100%;
            padding: 0.6rem 0.8rem;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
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
            cursor: pointer;
        }
        .btn-submit:hover { background: var(--dark-green); }
        .btn-cancel {
            background: white;
            color: var(--text-dark);
            border: 1px solid #e5e7eb;
            padding: 0.8rem 2rem;
            border-radius: 12px;
            text-decoration: none;
        }
        .button-group { display: flex; justify-content: center; gap: 1rem; margin-top: 2rem; }

        .alert-success, .alert-error { padding: 0.8rem; border-radius: 12px; margin-bottom: 1rem; }
        .alert-success { background: #d1fae5; color: var(--primary-green); }
        .alert-error { background: #fee2e2; color: #dc2626; }

        .photo-preview {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 2px dashed var(--primary-green);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 0.5rem;
            cursor: pointer;
            overflow: hidden;
        }
        .photo-preview img { width: 100%; height: 100%; object-fit: cover; }
        .help-text { font-size: 0.7rem; color: var(--text-light); margin-top: 0.3rem; }
    </style>
</head>
<body>

<div class="data-card">
    <a href="{{ route('admin.dashboard') }}" class="back-home">
        <i class="fas fa-arrow-right ml-1"></i> بازگشت به داشبورد
    </a>

    @if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
    <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <div class="header-section">
        <h2><i class="fas fa-chalkboard-teacher ml-2" style="color: var(--primary-green);"></i> افزودن استاد جدید</h2>
        <p>اطلاعات استاد را وارد کنید</p>
    </div>

    <form action="{{ route('admin.instructors.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row-custom">
            <div class="form-group">
                <label>نام <span class="text-danger">*</span></label>
                <input type="text" name="first_name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>نام خانوادگی <span class="text-danger">*</span></label>
                <input type="text" name="last_name" class="form-control" required>
            </div>
        </div>

        <div class="row-custom">
            <div class="form-group">
                <label>کد استاد <span class="text-danger">*</span></label>
                <input type="text" name="code" class="form-control" required placeholder="مثال: INS-001">
            </div>
            <div class="form-group">
                <label>وضعیت</label>
                <select name="is_active" class="form-select">
                    <option value="1">فعال</option>
                    <option value="0">غیرفعال</option>
                </select>
            </div>
        </div>

        <div class="row-custom">
            <div class="form-group">
                <label>ایمیل</label>
                <input type="email" name="email" class="form-control">
            </div>
            <div class="form-group">
                <label>تلفن</label>
                <input type="text" name="phone" class="form-control">
            </div>
        </div>

        <div class="form-group">
            <label>بخش‌های تدریس</label>
            <select name="department_ids[]" class="form-select" multiple style="min-height: 100px;">
                <option value="">انتخاب کنید...</option>
                @foreach($departments as $department)
                    <option value="{{ $department->id }}">{{ $department->name }}</option>
                @endforeach
            </select>
            <div class="help-text">با نگه داشتن کلید Ctrl می‌توانید چند بخش انتخاب کنید</div>
        </div>

        <div class="form-group">
            <label>توضیحات</label>
            <textarea name="description" class="form-control" rows="3"></textarea>
        </div>

        <div class="form-group">
            <label>عکس استاد</label>
            <input type="file" name="photo" class="form-control" id="photoInput" accept="image/*">
            <div class="photo-preview" id="photoPreview" onclick="document.getElementById('photoInput').click()">
                <i class="fas fa-camera fa-2x" style="color: var(--text-light);"></i>
            </div>
        </div>

        <div class="button-group">
            <button type="submit" class="btn-submit"><i class="fas fa-save ml-1"></i> ذخیره استاد</button>
            <a href="{{ route('admin.dashboard') }}" class="btn-cancel"><i class="fas fa-times ml-1"></i> انصراف</a>
        </div>
    </form>
</div>

<script>
    document.getElementById('photoInput')?.addEventListener('change', function(e) {
        let file = e.target.files[0];
        if(file) {
            let reader = new FileReader();
            reader.onload = function(event) {
                document.getElementById('photoPreview').innerHTML = `<img src="${event.target.result}" style="width:100%;height:100%;object-fit:cover;">`;
            }
            reader.readAsDataURL(file);
        }
    });
</script>
</body>
</html>