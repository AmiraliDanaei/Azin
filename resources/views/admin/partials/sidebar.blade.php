<div id="miniSidebar">
    <div class="brand-logo">
        <a class="d-none d-md-flex align-items-center gap-2" href="{{ route('admin.dashboard') }}">
            <span class="fw-bold fs-4 site-logo-text">HRDC System</span>
        </a>
    </div>
    
    <ul class="navbar-nav flex-column">
        <!-- Dashboard -->
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                <span class="nav-icon"><i class="ti ti-dashboard fs-5"></i></span>
                <span class="text">داشبورد</span>
            </a>
        </li>
        
        <li class="nav-item">
            <div class="nav-heading">مدیریت پرسنل</div>
            <hr class="mx-5 nav-line mb-1">
        </li>
        
        <!-- Employees List -->
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.employees.index') ? 'active' : '' }}" href="{{ route('admin.employees.index') }}">
                <span class="nav-icon"><i class="ti ti-users fs-5"></i></span>
                <span class="text">لیست پرسنل</span>
            </a>
        </li>
        
        <!-- Add Employee -->
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.employees.create') ? 'active' : '' }}" href="{{ route('admin.employees.create') }}">
                <span class="nav-icon"><i class="ti ti-user-plus fs-5"></i></span>
                <span class="text">ثبت پرسنل جدید</span>
            </a>
        </li>
        
        <li class="nav-item">
            <div class="nav-heading">مدیریت آموزش</div>
            <hr class="mx-5 nav-line mb-1">
        </li>
        
        <!-- Trainings (Coming Soon) -->
        <li class="nav-item">
            <a class="nav-link disabled text-gray-400" href="#">
                <span class="nav-icon"><i class="ti ti-book fs-5"></i></span>
                <span class="text">لیست آموزش‌ها</span>
            </a>
        </li>
        
        <li class="nav-item">
            <div class="nav-heading">کارت هوشمند</div>
            <hr class="mx-5 nav-line mb-1">
        </li>
        
        <!-- Export Cards -->
        <li class="nav-item">
            <a class="nav-link disabled text-gray-400" href="#">
                <span class="nav-icon"><i class="ti ti-id fs-5"></i></span>
                <span class="text">خروجی کارت‌ها</span>
            </a>
        </li>
        
        <li class="nav-item">
            <div class="nav-heading">ابزارها</div>
            <hr class="mx-5 nav-line mb-1">
        </li>
        
        <!-- Import Excel -->
        <li class="nav-item">
            <a class="nav-link disabled text-gray-400" href="#">
                <span class="nav-icon"><i class="ti ti-file-excel fs-5"></i></span>
                <span class="text">وارد کردن از اکسل</span>
            </a>
        </li>
        
        <!-- Backup -->
        <li class="nav-item">
            <a class="nav-link disabled text-gray-400" href="#">
                <span class="nav-icon"><i class="ti ti-database fs-5"></i></span>
                <span class="text">بکاپ گیری</span>
            </a>
        </li>
        
        <!-- Company Info -->
        <li class="nav-item mt-4">
            <div class="text-center py-3">
                <small class="text-muted">شرکت دانش بنیان نوآور</small><br>
                <small class="text-muted">مدآذین کو – آذین طب سلامت رازی</small>
            </div>
        </li>
    </ul>
</div>