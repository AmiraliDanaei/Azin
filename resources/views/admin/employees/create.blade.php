<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>افزودن پرسنل جدید</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --g1: #059669;
            --g2: #065f46;
            --g3: #d1fae5;
            --g4: #ecfdf5;
            --tx: #111827;
            --ts: #6b7280;
            --bg: #f3f4f6;
            --wh: #fff;
            --bd: #e5e7eb;
            --ra: 12px;
            --ra2: 8px;
        }
        * { box-sizing: border-box; font-family: 'Vazirmatn', 'Segoe UI', sans-serif; }
        body {
            background: linear-gradient(135deg, var(--g2) 0%, var(--g1) 100%);
            min-height: 100vh;
            padding: 1.5rem;
            direction: rtl;
        }

        .pg-wrap { max-width: 880px; margin: 0 auto; display: flex; flex-direction: column; gap: 1rem; }

        .pg-header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 1rem 1.25rem;
            background: var(--wh); border: 1px solid var(--bd); border-radius: var(--ra);
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        .pg-title { display: flex; align-items: center; gap: 10px; }
        .pg-title i { font-size: 20px; color: var(--g1); }
        .pg-title h1 { font-size: 16px; font-weight: 600; color: var(--tx); margin: 0; }
        .pg-title p  { font-size: 12px; color: var(--ts); margin: 2px 0 0; }
        .back-btn {
            display: flex; align-items: center; gap: 6px;
            font-size: 13px; color: var(--ts);
            border: 1px solid var(--bd); border-radius: var(--ra2);
            padding: 6px 12px; background: var(--wh); text-decoration: none;
            transition: background .15s;
        }
        .back-btn:hover { background: var(--bg); color: var(--tx); }

        .section-card {
            background: var(--wh);
            border: 1px solid var(--bd);
            border-radius: var(--ra);
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        .section-head {
            display: flex; align-items: center; gap: 8px;
            padding: 11px 16px;
            background: linear-gradient(135deg, var(--g2) 0%, var(--g1) 100%);
            border-bottom: 1px solid var(--bd);
        }
        .section-head i { font-size: 15px; color: #fff; }
        .section-head span { font-size: 13px; font-weight: 600; color: #fff; }
        .section-body { padding: 16px; background: #fafafa; }
        .sec-divider { height: 1px; background: var(--bd); }

        .form-grid { display: grid; gap: 12px; }
        .cols2 { grid-template-columns: 1fr 1fr; }
        .cols3 { grid-template-columns: 1fr 1fr 1fr; }
        .cols1 { grid-template-columns: 1fr; }

        .field { display: flex; flex-direction: column; gap: 5px; }
        .field label { font-size: 12px; font-weight: 600; color: var(--ts); }
        .field label .req { color: #ef4444; margin-right: 2px; }
        .field input, .field select, .field textarea {
            width: 100%; height: 38px;
            border: 1px solid var(--bd); border-radius: var(--ra2);
            padding: 0 10px; font-size: 13px; color: var(--tx);
            background: var(--wh); outline: none;
            font-family: 'Vazirmatn', sans-serif;
            transition: border-color .15s, box-shadow .15s;
        }
        .field input:focus, .field select:focus, .field textarea:focus {
            border-color: var(--g1);
            box-shadow: 0 0 0 3px rgba(5,150,105,.1);
        }
        .field .hint { font-size: 11px; color: var(--ts); }

        .info-banner {
            display: flex; align-items: flex-start; gap: 8px;
            padding: 10px 12px;
            background: linear-gradient(135deg, var(--g4) 0%, #ffffff 100%);
            border: 1px solid var(--g3);
            border-radius: var(--ra2);
            font-size: 12px; color: var(--g2); line-height: 1.6;
        }
        .info-banner i { font-size: 14px; flex-shrink: 0; margin-top: 2px; color: var(--g1); }

        .alert-err {
            background: #fef2f2; border: 1px solid #fecaca;
            border-radius: var(--ra); padding: 12px 16px;
            color: #dc2626; font-size: 13px;
        }
        .alert-err ul { margin: 6px 0 0 0; padding-right: 18px; }
        .alert-ok {
            background: var(--g4); border: 1px solid var(--g3);
            border-radius: var(--ra); padding: 12px 16px;
            color: var(--g2); font-size: 13px;
        }

        .toggle-row { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .toggle-row label { font-size: 13px; color: var(--tx); cursor: pointer; margin: 0; }
        .toggle-row .hint { font-size: 11px; color: var(--ts); }
        input[type=checkbox] { width: 16px; height: 16px; cursor: pointer; accent-color: var(--g1); }

        .multi-pos-grid {
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 4px; max-height: 200px; overflow-y: auto;
            border: 1px solid var(--bd); border-radius: var(--ra2); padding: 8px;
            background: var(--wh);
        }
        .pos-check-item {
            display: flex; align-items: center; gap: 7px;
            padding: 6px 8px; border-radius: var(--ra2);
            font-size: 12px; color: var(--tx); cursor: pointer;
        }
        .pos-check-item:hover { background: var(--g4); }
        .pos-check-item input { width: 14px; height: 14px; accent-color: var(--g1); flex-shrink: 0; }
        .pos-check-item.disabled-item { opacity: 0.5; pointer-events: none; }

        .star-display { display: flex; gap: 3px; align-items: center; height: 38px; }
        .star-display i { font-size: 18px; }
        .star-on  { color: #f59e0b; }
        .star-off { color: var(--bd); }

        .photo-zone { display: flex; gap: 16px; align-items: flex-start; }
        .photo-preview {
            width: 90px; height: 90px; border-radius: var(--ra);
            border: 2px solid var(--g3); background: var(--bg);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; overflow: hidden;
        }
        .photo-preview i { font-size: 28px; color: var(--ts); }
        .photo-preview img { width: 100%; height: 100%; object-fit: cover; display: none; }
        .photo-info { flex: 1; display: flex; flex-direction: column; gap: 6px; padding-top: 4px; }
        .file-drop-zone {
            border: 2px dashed var(--g3); border-radius: var(--ra2); padding: 12px;
            text-align: center; cursor: pointer; background: var(--g4);
            transition: border-color .15s, background .15s;
        }
        .file-drop-zone:hover { border-color: var(--g1); background: #ffffff; }
        .file-drop-label { font-size: 12px; color: var(--ts); cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px; }
        .file-drop-label i { font-size: 15px; color: var(--g1); }

        .footer-actions {
            display: flex; align-items: center; justify-content: flex-end; gap: 10px;
            padding: 14px 16px;
            background: linear-gradient(135deg, var(--g4) 0%, #ffffff 100%);
            border-top: 1px solid var(--bd);
        }
        .btn-save {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 9px 22px; background: var(--g1); color: #fff;
            border: none; border-radius: var(--ra2); font-size: 13px; font-weight: 600;
            cursor: pointer; font-family: 'Vazirmatn', sans-serif;
            transition: background .15s;
        }
        .btn-save:hover { background: var(--g2); }
        .btn-cancel-link {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 9px 18px; background: var(--wh); color: var(--ts);
            border: 1px solid var(--bd); border-radius: var(--ra2);
            font-size: 13px; text-decoration: none;
            transition: background .15s;
        }
        .btn-cancel-link:hover { background: var(--bg); color: var(--tx); }

        hr { border: none; border-top: 1px solid var(--bd); margin: 8px 0; }

        @media(max-width: 680px) {
            .cols2, .cols3 { grid-template-columns: 1fr; }
            .pg-header { flex-direction: column; align-items: flex-start; gap: 10px; }
            .multi-pos-grid { grid-template-columns: 1fr; }
            .photo-zone { flex-direction: column; align-items: center; }
        }
    </style>
</head>
<body>
<div class="pg-wrap">

    {{-- ── page header ── --}}
    <div class="pg-header">
        <div class="pg-title">
            <i class="fas fa-user-plus"></i>
            <div>
                <h1>افزودن پرسنل جدید</h1>
                <p>اطلاعات را بخش به بخش وارد کنید</p>
            </div>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="back-btn">
            <i class="fas fa-arrow-right"></i> بازگشت
        </a>
    </div>

    {{-- ── alerts ── --}}
    @if($errors->any())
    <div class="alert-err">
        <strong><i class="fas fa-exclamation-circle"></i> لطفاً موارد زیر را بررسی کنید:</strong>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @if(session('error'))
    <div class="alert-err"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
    @endif

    @if(session('success'))
    <div class="alert-ok"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.employees.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

    <div class="section-card">

        {{-- ── ۱. اطلاعات شخصی ── --}}
        <div class="section-head">
            <i class="fas fa-id-badge"></i>
            <span>اطلاعات شخصی</span>
        </div>
        <div class="section-body">
            <div class="form-grid cols2">
                <div class="field">
                    <label>نام <span class="req">*</span></label>
                    <input type="text" name="first_name" value="{{ old('first_name') }}" placeholder="نام" required>
                </div>
                <div class="field">
                    <label>نام خانوادگی <span class="req">*</span></label>
                    <input type="text" name="last_name" value="{{ old('last_name') }}" placeholder="نام خانوادگی" required>
                </div>
                <div class="field">
                    <label>کد پرسنلی <span class="req">*</span></label>
                    <input type="text" name="personnel_code" value="{{ old('personnel_code') }}" placeholder="مثال: ۸۵۰" required>
                </div>
                <div class="field">
                    <label>کد ملی</label>
                    <input type="text" name="national_code" value="{{ old('national_code') }}" placeholder="۱۰ رقم" dir="ltr">
                </div>
                <div class="field">
                    <label>ایمیل</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="example@company.com" dir="ltr">
                </div>
                <div class="field">
                    <label>تلفن</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" placeholder="۰۹۱۲..." dir="ltr">
                </div>
            </div>
        </div>

        <div class="sec-divider"></div>

        {{-- ── ۲. اطلاعات سازمانی ── --}}
        <div class="section-head">
            <i class="fas fa-building"></i>
            <span>اطلاعات سازمانی</span>
        </div>
        <div class="section-body">
            <div class="form-grid cols2">
                <div class="field">
                    <label>کارخانه <span class="req">*</span></label>
                    <select name="factory_id" required>
                        <option value="">انتخاب کارخانه...</option>
                        @foreach($factories as $factory)
                            <option value="{{ $factory->id }}" {{ old('factory_id') == $factory->id ? 'selected' : '' }}>
                                {{ $factory->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label>بخش <span class="req">*</span></label>
                    <select name="department_id" required>
                        <option value="">انتخاب بخش...</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                                {{ $dept->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label>تاریخ ورود <span class="req">*</span></label>
                    <input type="date" name="join_date" value="{{ old('join_date') }}" required>
                </div>
            </div>
        </div>

        <div class="sec-divider"></div>

        {{-- ── ۳. سطح و ستاره ── --}}
        <div class="section-head">
            <i class="fas fa-star"></i>
            <span>سطح مهارتی و ستاره</span>
        </div>
        <div class="section-body" style="display:flex;flex-direction:column;gap:14px">
            <div class="info-banner">
                <i class="fas fa-info-circle"></i>
                <span>
                    <strong>سطح مهارتی</strong> بر اساس تعداد پست‌های قابل پوشش تعیین می‌شود (مبتدی=۱ پست، متخصص=۶+ پست).
                    <strong>ستاره‌ها</strong> بر اساس آموزش و سابقه کار محاسبه می‌شوند و کاملاً مستقل از سطح هستند.
                </span>
            </div>
            <div class="form-grid cols3">
                <div class="field">
                    <label>سطح مهارتی <span class="req">*</span></label>
                    <select name="current_level_id" required>
                        @foreach($levels as $level)
                            <option value="{{ $level->id }}" {{ old('current_level_id') == $level->id ? 'selected' : '' }}>
                                {{ $level->title }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label>تعداد ستاره کل</label>
                    <select name="total_stars" id="starSelect" onchange="updateStars(this.value)">
                        @for($i = 1; $i <= 6; $i++)
                            <option value="{{ $i }}" {{ old('total_stars', 1) == $i ? 'selected' : '' }}>
                                {{ $i }} ستاره
                            </option>
                        @endfor
                    </select>
                    <span class="hint">بر اساس آموزش + سابقه (۱ تا ۶)</span>
                </div>
                <div class="field">
                    <label>نمایش ستاره</label>
                    <div class="star-display" id="starDisplay">
                        @for($i = 1; $i <= 6; $i++)
                            <i class="fas fa-star {{ $i <= old('total_stars', 1) ? 'star-on' : 'star-off' }}"></i>
                        @endfor
                    </div>
                </div>
            </div>
        </div>

        <div class="sec-divider"></div>

        {{-- ── ۴. سمت شغلی (اصلاح شده نهایی) ── --}}
        <div class="section-head">
            <i class="fas fa-briefcase"></i>
            <span>سمت شغلی</span>
        </div>
        <div class="section-body" style="display:flex;flex-direction:column;gap:14px">

            {{-- سمت اصلی --}}
            <div class="field" style="max-width:340px">
                <label>سمت اصلی <span class="req">*</span></label>
                <select name="position_id" id="main_position" required>
                    <option value="">انتخاب سمت اصلی...</option>
                    @foreach($positions as $pos)
                        <option value="{{ $pos->id }}" {{ old('position_id') == $pos->id ? 'selected' : '' }}>
                            {{ $pos->title }}
                        </option>
                    @endforeach
                </select>
                <span class="hint">سمت اصلی فرد (اجباری)</span>
            </div>

            <hr style="border-color:var(--bd); margin:4px 0;">

            {{-- سمت‌های اضافی --}}
            <div class="toggle-row">
                <input type="checkbox" name="is_multi_position" id="is_multi_position"
                       value="1" onchange="toggleMultiPos(this.checked)"
                       {{ old('is_multi_position') ? 'checked' : '' }}>
                <label for="is_multi_position">این پرسنل سمت‌های دیگری هم دارد؟</label>
                <span class="hint">در صورت فعال بودن، سمت‌های اضافی را انتخاب کنید</span>
            </div>

            <div id="multiPosWrap" {{ old('is_multi_position') ? '' : 'style=display:none' }}>
                <div class="field">
                    <label>سمت‌های اضافی</label>
                    <div class="multi-pos-grid">
                        @foreach($positions as $pos)
                            @php 
                                $oldPositions = old('position_ids', []);
                                $isMainPosition = old('position_id') == $pos->id;
                            @endphp
                            <label class="pos-check-item {{ $isMainPosition ? 'disabled-item' : '' }}">
                                <input type="checkbox" name="position_ids[]"
                                       value="{{ $pos->id }}"
                                       id="pos_{{ $pos->id }}"
                                       class="position-checkbox"
                                       {{ in_array($pos->id, $oldPositions) && !$isMainPosition ? 'checked' : '' }}
                                       {{ $isMainPosition ? 'disabled' : '' }}>
                                {{ $pos->title }}
                                @if($isMainPosition)
                                    <span style="font-size:10px;color:#059669;">(سمت اصلی)</span>
                                @endif
                            </label>
                        @endforeach
                    </div>
                    <span class="hint">سمت‌های دیگری که این فرد می‌تواند انجام دهد</span>
                </div>
            </div>
        </div>

        <div class="sec-divider"></div>

        {{-- ── ۵. عکس پرسنلی ── --}}
        <div class="section-head">
            <i class="fas fa-camera"></i>
            <span>عکس پرسنلی</span>
        </div>
        <div class="section-body">
            <div class="photo-zone">
                <div class="photo-preview" id="photoPreview">
                    <i class="fas fa-user" id="photoIcon"></i>
                    <img id="photoImg" alt="">
                </div>
                <div class="photo-info">
                    <div class="file-drop-zone" onclick="document.getElementById('photoFile').click()">
                        <label class="file-drop-label">
                            <i class="fas fa-upload"></i>
                            کلیک کنید یا عکس را اینجا بکشید
                        </label>
                        <input type="file" id="photoFile" name="photo"
                               accept="image/jpg,image/jpeg,image/png"
                               onchange="previewPhoto(this)" style="display:none">
                    </div>
                    <span class="hint">
                        <i class="fas fa-info-circle"></i> فرمت‌های مجاز: JPG، PNG — حداکثر ۳ مگابایت
                    </span>
                    <span class="hint">ابعاد مناسب: تصویر پرسنلی (سر و شانه‌ها)</span>
                </div>
            </div>
        </div>

        {{-- ── ۶. نظر سرپرست (جدید) ── --}}
        <div class="sec-divider"></div>
        <div class="section-head">
            <i class="fas fa-user-tie" style="color: #8b5cf6;"></i>
            <span>نظر سرپرست</span>
        </div>
        <div class="section-body">
            <div class="form-grid cols1">
                <div class="field">
                    <label>نظر سرپرست</label>
                    <textarea name="supervisor_feedback" class="form-control" rows="3" placeholder="نظرات و ارزیابی سرپرست...">{{ old('supervisor_feedback') }}</textarea>
                    <span class="hint">در صورت وجود، نظرات سرپرست را وارد کنید</span>
                </div>
            </div>
        </div>
        <!-- ============================================================ -->

        {{-- ── footer ── --}}
        <div class="footer-actions">
            <a href="{{ route('admin.employees.index') }}" class="btn-cancel-link">
                <i class="fas fa-times"></i> انصراف
            </a>
            <button type="submit" class="btn-save">
                <i class="fas fa-save"></i> ثبت اطلاعات
            </button>
        </div>

    </div>{{-- end section-card --}}
    </form>

</div>{{-- end pg-wrap --}}

<script>
/* ── ستاره‌ها ── */
function updateStars(val) {
    val = parseInt(val);
    document.querySelectorAll('#starDisplay i').forEach((s, i) => {
        s.className = 'fas fa-star ' + (i < val ? 'star-on' : 'star-off');
    });
}

/* ── چند سمت ── */
function toggleMultiPos(checked) {
    document.getElementById('multiPosWrap').style.display = checked ? 'block' : 'none';
}

/* ── پیش‌نمایش عکس ── */
function previewPhoto(input) {
    const file = input.files[0];
    if (!file) return;

    if (file.size > 3 * 1024 * 1024) {
        alert('حجم فایل بیشتر از ۳ مگابایت است. لطفاً عکس را کوچکتر کنید.');
        input.value = '';
        return;
    }

    const reader = new FileReader();
    reader.onload = e => {
        const img = document.getElementById('photoImg');
        img.src = e.target.result;
        img.style.display = 'block';
        document.getElementById('photoIcon').style.display = 'none';
    };
    reader.readAsDataURL(file);
}

/* ── مقداردهی اولیه ── */
document.addEventListener('DOMContentLoaded', () => {
    updateStars(document.getElementById('starSelect').value);
    @if(old('is_multi_position'))
        toggleMultiPos(true);
    @endif
});
</script>

</body>
</html>