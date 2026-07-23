<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>افزودن کارخانه جدید</title>
    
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
        .back-home:hover {
            background: var(--light-green);
            color: var(--dark-green);
        }

        .form-header {
            border-bottom: 1px solid #f3f4f6;
            padding-bottom: 1rem;
            margin-bottom: 1.5rem;
        }
        .form-header h4 {
            margin: 0;
            font-weight: 700;
            color: var(--text-dark);
        }
        .form-header p {
            margin: 0.3rem 0 0 0;
            font-size: 0.85rem;
            color: var(--text-light);
        }

        .form-label {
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

        .btn-save {
            background: var(--primary-green);
            color: white;
            border: none;
            padding: 0.6rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-save:hover { background: var(--dark-green); }

        .btn-cancel {
            background: white;
            color: var(--text-dark);
            border: 1px solid #e5e7eb;
            padding: 0.6rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
        }
        .btn-cancel:hover { background: #f3f4f6; }

        .button-group {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 2rem;
        }

        .required-star { color: #ef4444; margin-right: 3px; }
        .help-text { font-size: 0.7rem; color: var(--text-light); margin-top: 0.3rem; }
        .row-custom { margin-bottom: 1rem; }
    </style>
</head>
<body>

<div class="data-card">
    <a href="{{ route('admin.dashboard') }}" class="back-home">
        <i class="fas fa-arrow-right ml-1"></i> بازگشت به داشبورد
    </a>

    <div class="form-header">
        <h4><i class="fas fa-plus-circle ml-2" style="color: var(--primary-green);"></i> افزودن کارخانه جدید</h4>
        <p>اطلاعات کارخانه را وارد کنید. فیلدهای دارای <span style="color: #ef4444;">*</span> اجباری هستند.</p>
    </div>

    <form action="{{ route('admin.factories.store') }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-md-6">
                <div class="row-custom">
                    <label class="form-label">نام کارخانه <span class="required-star">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="row-custom">
                    <label class="form-label">کد کارخانه <span class="required-star">*</span></label>
                    <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code') }}" required placeholder="مثال: AZIN-004">
                    <div class="help-text">کد یکتا برای شناسایی کارخانه</div>
                    @error('code') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
            </div>
        </div>

        <div class="row-custom">
            <label class="form-label">آدرس</label>
            <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="3">{{ old('address') }}</textarea>
            @error('address') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="row-custom">
                    <label class="form-label">ایمیل</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
                    @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="row-custom">
                    <label class="form-label">وضعیت</label>
                    <select name="is_active" class="form-select">
                        <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>فعال</option>
                        <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>غیرفعال</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="button-group">
            <button type="submit" class="btn-save"><i class="fas fa-save ml-1"></i> ذخیره کارخانه</button>
            <a href="{{ route('admin.factories.index') }}" class="btn-cancel"><i class="fas fa-times ml-1"></i> انصراف</a>
        </div>
    </form>
</div>

</body>
</html>