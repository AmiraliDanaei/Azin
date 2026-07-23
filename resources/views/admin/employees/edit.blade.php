<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ویرایش پرسنل</title>
    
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
            max-width: 1200px;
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

        .required-star { color: #ef4444; margin-right: 3px; }
        .row-custom { margin-bottom: 1rem; }
        .photo-preview { width: 150px; height: 150px; border-radius: 16px; border: 2px solid var(--light-green); display: flex; align-items: center; justify-content: center; background: var(--bg-light); overflow: hidden; margin-bottom: 1rem; }
        .info-badge { background: var(--light-green); color: var(--primary-green); padding: 0.3rem 0.8rem; border-radius: 10px; font-size: 0.75rem; font-weight: 600; display: inline-block; }
        .button-group { display: flex; justify-content: center; gap: 1rem; margin-top: 2rem; }
        
        .help-text {
            font-size: 0.7rem;
            color: var(--text-light);
            margin-top: 0.3rem;
        }
        
        .multi-position-box {
            background: var(--bg-light);
            padding: 1rem;
            border-radius: 12px;
        }
        
        .position-checkbox {
            width: 18px !important;
            height: 18px !important;
            margin-left: 8px !important;
        }
        
        .primary-radio {
            width: 16px !important;
            height: 16px !important;
            margin-left: 5px !important;
        }

        /* ====== استایل اخطار ====== */
        .photo-error {
            color: #ef4444;
            font-size: 0.75rem;
            margin-top: 0.5rem;
            display: none;
        }
        .photo-error.show {
            display: block;
        }
        .photo-input-error {
            border-color: #ef4444 !important;
        }
        .photo-input-success {
            border-color: #059669 !important;
        }
    </style>
</head>
<body>

<div class="data-card">
    <a href="{{ route('admin.dashboard') }}" class="back-home">
        <i class="fas fa-arrow-right ml-1"></i> بازگشت به داشبورد
    </a>

    <div class="form-header">
        <h4><i class="fas fa-user-edit ml-2" style="color: var(--primary-green);"></i> ویرایش پرسنل</h4>
        <p>در حال ویرایش اطلاعات <strong>{{ $employee->full_name }}</strong> با کد پرسنلی <strong>{{ $employee->personnel_code }}</strong></p>
    </div>

    <form action="{{ route('admin.employees.update', $employee) }}" method="POST" enctype="multipart/form-data" id="editForm">
        @csrf @method('PUT')

        <div class="row">
            <div class="col-md-8">
                <div class="row">
                    <div class="col-md-6"><div class="row-custom"><label class="form-label">نام <span class="required-star">*</span></label><input type="text" name="first_name" class="form-control" value="{{ old('first_name', $employee->first_name) }}" required></div></div>
                    <div class="col-md-6"><div class="row-custom"><label class="form-label">نام خانوادگی <span class="required-star">*</span></label><input type="text" name="last_name" class="form-control" value="{{ old('last_name', $employee->last_name) }}" required></div></div>
                </div>

                <div class="row">
                    <div class="col-md-6"><div class="row-custom"><label class="form-label">کد پرسنلی <span class="required-star">*</span></label><input type="text" name="personnel_code" class="form-control" value="{{ old('personnel_code', $employee->personnel_code) }}" required></div></div>
                    <div class="col-md-6"><div class="row-custom"><label class="form-label">کد ملی</label><input type="text" name="national_code" class="form-control" value="{{ old('national_code', $employee->national_code) }}"></div></div>
                </div>

                <div class="row">
                    <div class="col-md-6"><div class="row-custom"><label class="form-label">کارخانه <span class="required-star">*</span></label><select name="factory_id" class="form-select" required>@foreach($factories as $factory)<option value="{{ $factory->id }}" {{ old('factory_id', $employee->factory_id) == $factory->id ? 'selected' : '' }}>{{ $factory->name }}</option>@endforeach</select></div></div>
                    <div class="col-md-6"><div class="row-custom"><label class="form-label">بخش اصلی <span class="required-star">*</span></label><select name="department_id" class="form-select" id="department_id" required>@foreach($departments as $department)<option value="{{ $department->id }}" {{ old('department_id', $employee->department_id) == $department->id ? 'selected' : '' }}>{{ $department->name }}</option>@endforeach</select></div></div>
                </div>

                <!-- بخش چندسمتی -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="row-custom">
                            <div class="form-check">
                                <input type="checkbox" name="is_multi_position" id="is_multi_position" class="form-check-input" value="1" {{ $employee->is_multi_position ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_multi_position">
                                    <i class="fas fa-layer-group ml-1"></i> این پرسنل چند سمت دارد؟
                                </label>
                                <small class="text-muted d-block">در صورت فعال بودن، می‌توانید چند سمت برای این پرسنل انتخاب کنید</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- بخش سمت عادی (پیش‌فرض) -->
                <div id="single_position_section" style="{{ $employee->is_multi_position ? 'display: none;' : '' }}">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row-custom">
                                <label class="form-label">سمت <span class="required-star">*</span></label>
                                <select name="position_id" class="form-select">
                                    <option value="">انتخاب کنید...</option>
                                    @foreach($positions as $position)
                                        <option value="{{ $position->id }}" {{ old('position_id', $employee->position_id) == $position->id ? 'selected' : '' }}>{{ $position->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- بخش چندسمتی -->
                <div id="multi_position_section" style="{{ $employee->is_multi_position ? '' : 'display: none;' }}">
                    <div class="multi-position-box">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row-custom">
                                    <label class="form-label">سمت‌ها (چندگانه) <span class="required-star">*</span></label>
                                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 0.5rem; max-height: 300px; overflow-y: auto; border: 1px solid #e5e7eb; border-radius: 10px; padding: 0.8rem; background: white;">
                                        @foreach($positions as $position)
                                            @php
                                                $selectedPositions = $employee->positions->pluck('id')->toArray();
                                                $isPrimary = ($employee->positions->where('pivot.is_primary', true)->first()?->id == $position->id);
                                            @endphp
                                            <div class="form-check" style="margin: 0; padding: 0.3rem;">
                                                <input type="checkbox" 
                                                       name="position_ids[]" 
                                                       value="{{ $position->id }}" 
                                                       id="pos_{{ $position->id }}"
                                                       class="form-check-input position-checkbox"
                                                       data-position-id="{{ $position->id }}"
                                                       {{ in_array($position->id, $selectedPositions) ? 'checked' : '' }}
                                                       onchange="updatePrimaryPositionOptions()">
                                                <label class="form-check-label" for="pos_{{ $position->id }}" style="font-size: 0.8rem;">
                                                    {{ $position->title }}
                                                </label>
                                                <br>
                                                <div class="form-check form-check-inline mt-1" style="margin-right: 1.5rem;">
                                                    <input type="radio" 
                                                           name="primary_position_id" 
                                                           value="{{ $position->id }}" 
                                                           id="primary_{{ $position->id }}"
                                                           class="form-check-input primary-radio"
                                                           {{ ($isPrimary && in_array($position->id, $selectedPositions)) ? 'checked' : '' }}
                                                           {{ !in_array($position->id, $selectedPositions) ? 'disabled' : '' }}>
                                                    <label class="form-check-label small" for="primary_{{ $position->id }}" style="font-size: 0.65rem;">
                                                        <i class="fas fa-star text-warning"></i> اصلی
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div id="primary_warning" class="alert alert-warning mt-2" style="display: none; font-size: 0.7rem; padding: 0.4rem;">
                                        <i class="fas fa-exclamation-triangle"></i> لطفاً حداقل یک سمت را انتخاب کنید و یک سمت اصلی مشخص کنید.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ========== سطح مهارتی و ستاره کل ========== -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="row-custom">
                            <label class="form-label">سطح مهارتی <span class="required-star">*</span></label>
                            <select name="current_level_id" class="form-select" required>
                                @foreach($levels as $level)
                                    <option value="{{ $level->id }}" {{ old('current_level_id', $employee->current_level_id) == $level->id ? 'selected' : '' }}>
                                        {{ $level->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="row-custom">
                            <label class="form-label">تعداد ستاره کل</label>
                            <input type="number" name="total_stars" class="form-control" 
                                   value="{{ old('total_stars', $employee->total_stars ?? 1) }}" 
                                   min="1" max="6" step="1" required>
                            <small class="help-text">در صورت تغییر، سطح به طور خودکار هماهنگ می‌شود (1-6)</small>
                        </div>
                    </div>
                </div>
                <!-- ========== پایان سطح و ستاره ========== -->

                <div class="row">
                    <div class="col-md-6"><div class="row-custom"><label class="form-label">تاریخ ورود <span class="required-star">*</span></label><input type="date" name="join_date" class="form-control" value="{{ old('join_date', $employee->join_date->format('Y-m-d')) }}" required></div></div>
                    <div class="col-md-6"><div class="row-custom"><label class="form-label">تلفن</label><input type="text" name="phone" class="form-control" value="{{ old('phone', $employee->phone) }}"></div></div>
                </div>

                <div class="row">
                    <div class="col-md-6"><div class="row-custom"><label class="form-label">ایمیل</label><input type="email" name="email" class="form-control" value="{{ old('email', $employee->email) }}"></div></div>
                </div>

                <!-- ============================================================ -->
                <!-- 🆕 بخش نظر سرپرست (جدید) -->
                <!-- ============================================================ -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="row-custom">
                            <label class="form-label">نظر سرپرست</label>
                            <textarea name="supervisor_feedback" class="form-control" rows="3" placeholder="نظرات و ارزیابی سرپرست درباره این پرسنل...">{{ old('supervisor_feedback', $employee->supervisor_feedback) }}</textarea>
                            <small class="help-text">نظرات سرپرست یا ارزیابی‌های دوره‌ای را در اینجا ثبت کنید</small>
                        </div>
                    </div>
                </div>
                <!-- ============================================================ -->

                <div class="row-custom">
                    <div class="info-badge d-inline-block"><i class="fas fa-star ml-1"></i> ستاره فعلی: {{ $employee->total_stars }} از 6</div>
                    <div class="info-badge d-inline-block mx-2"><i class="fas fa-chart-line ml-1"></i> پیشرفت: {{ $employee->training_progress }}%</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="text-center">
                    <label class="form-label">عکس پرسنلی</label>
                    <div class="photo-preview mx-auto" id="photoPreview">
                        @if($employee->photo_path) <img src="{{ $employee->photo_url }}" alt="عکس پرسنل" style="width: 100%; height: 100%; object-fit: cover;"> @else <i class="fas fa-camera fa-3x" style="color: var(--text-light);"></i> @endif
                    </div>
                    <input type="file" name="photo" class="form-control" id="photoInput" accept="image/jpeg,image/png,image/jpg">
                    <div id="photoError" class="photo-error">
                        <i class="fas fa-exclamation-circle ml-1"></i>
                        <span id="photoErrorMessage">حجم عکس نباید بیشتر از ۳ مگابایت باشد.</span>
                    </div>
                    <small class="text-muted d-block mt-2">فرمت‌های مجاز: JPG, PNG | حداکثر 3 مگابایت</small>
                    <small class="text-muted d-block">در صورت عدم انتخاب، عکس قبلی حفظ می‌شود.</small>
                </div>
            </div>
        </div>

        <div class="button-group">
            <button type="submit" class="btn-save"><i class="fas fa-save ml-1"></i> بروزرسانی اطلاعات</button>
            <a href="{{ route('admin.employees.index') }}" class="btn-cancel"><i class="fas fa-times ml-1"></i> انصراف</a>
            <button type="button" class="btn-delete" onclick="confirmDelete()"><i class="fas fa-trash ml-1"></i> حذف پرسنل</button>
        </div>
    </form>

    <form id="delete-form" action="{{ route('admin.employees.destroy', $employee) }}" method="POST" style="display: none;">@csrf @method('DELETE')</form>
</div>

<script>
    // ====== اعتبارسنجی عکس با AJAX ======
    document.getElementById('photoInput')?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        const errorDiv = document.getElementById('photoError');
        const errorMsg = document.getElementById('photoErrorMessage');
        const input = this;

        // حذف کلاس‌های قبلی
        input.classList.remove('photo-input-error', 'photo-input-success');
        errorDiv.classList.remove('show');

        if (file) {
            // بررسی حجم (حداکثر 3 مگابایت = 3072 KB = 3145728 bytes)
            const maxSize = 3 * 1024 * 1024; // 3 MB

            if (file.size > maxSize) {
                // نمایش خطا
                const sizeInMB = (file.size / (1024 * 1024)).toFixed(2);
                errorMsg.textContent = `حجم عکس (${sizeInMB} مگابایت) بیشتر از حد مجاز (۳ مگابایت) است.`;
                errorDiv.classList.add('show');
                input.classList.add('photo-input-error');
                
                // پاک کردن فایل انتخاب شده
                input.value = '';
                return;
            }

            // بررسی فرمت
            const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
            if (!allowedTypes.includes(file.type)) {
                errorMsg.textContent = `فرمت فایل (${file.type}) مجاز نیست. فقط JPG و PNG مجاز هستند.`;
                errorDiv.classList.add('show');
                input.classList.add('photo-input-error');
                input.value = '';
                return;
            }

            // همه چیز اوکی
            input.classList.add('photo-input-success');
            errorDiv.classList.remove('show');

            // پیش‌نمایش عکس
            const reader = new FileReader();
            reader.onload = function(event) {
                document.getElementById('photoPreview').innerHTML = 
                    `<img src="${event.target.result}" alt="پیش‌نمایش" style="width: 100%; height: 100%; object-fit: cover;">`;
            };
            reader.readAsDataURL(file);
        }
    });

    // ====== جلوگیری از ارسال فرم در صورت وجود خطا ======
    document.getElementById('editForm')?.addEventListener('submit', function(e) {
        const errorDiv = document.getElementById('photoError');
        if (errorDiv.classList.contains('show')) {
            e.preventDefault();
            alert('لطفاً مشکل عکس را برطرف کنید.');
            return false;
        }
    });

    // ====== بقیه اسکریپت‌ها ======
    function updatePrimaryPositionOptions() {
        const checkboxes = document.querySelectorAll('#multi_position_section .position-checkbox');
        const radioButtons = document.querySelectorAll('#multi_position_section .primary-radio');
        const warningDiv = document.getElementById('primary_warning');
        let anyChecked = false;
        
        radioButtons.forEach(radio => {
            radio.disabled = true;
            radio.checked = false;
        });
        
        checkboxes.forEach(checkbox => {
            if (checkbox.checked) {
                anyChecked = true;
                const positionId = checkbox.value;
                const correspondingRadio = document.getElementById(`primary_${positionId}`);
                if (correspondingRadio) {
                    correspondingRadio.disabled = false;
                }
            }
        });
        
        if (!anyChecked && warningDiv) {
            warningDiv.style.display = 'block';
        } else if (warningDiv) {
            warningDiv.style.display = 'none';
        }
        
        const checkedCheckboxes = Array.from(checkboxes).filter(cb => cb.checked);
        if (checkedCheckboxes.length === 1) {
            const onlyPositionId = checkedCheckboxes[0].value;
            const onlyRadio = document.getElementById(`primary_${onlyPositionId}`);
            if (onlyRadio) {
                onlyRadio.checked = true;
            }
        }
    }
    
    const multiPositionCheckbox = document.getElementById('is_multi_position');
    const singlePositionSection = document.getElementById('single_position_section');
    const multiPositionSection = document.getElementById('multi_position_section');
    
    if (multiPositionCheckbox) {
        multiPositionCheckbox.addEventListener('change', function() {
            if(this.checked) {
                singlePositionSection.style.display = 'none';
                multiPositionSection.style.display = 'block';
            } else {
                singlePositionSection.style.display = 'block';
                multiPositionSection.style.display = 'none';
            }
            updatePrimaryPositionOptions();
        });
    }
    
    function confirmDelete() { 
        if(confirm('آیا از حذف این پرسنل اطمینان دارید؟')) 
            document.getElementById('delete-form').submit(); 
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        updatePrimaryPositionOptions();
    });
</script>
</body>
</html>