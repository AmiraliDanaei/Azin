<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'سیستم مدیریت آموزش HRDC')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * { font-family: 'Tahoma', sans-serif; }
        
        body {
            direction: rtl;
            background-color: #f8f9fa;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        /* ====== سایدبار ====== */
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #065f46 0%, #059669 100%);
            padding: 1rem;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }
        .sidebar .brand {
            color: #fff;
            text-align: center;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar .brand h5 { font-weight: 700; margin: 0; }
        .sidebar .brand small { opacity: 0.6; font-size: 0.7rem; }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 0.6rem 1rem;
            border-radius: 10px;
            margin-bottom: 2px;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover { background: rgba(255,255,255,0.15); color: #fff; }
        .sidebar .nav-link.active { background: rgba(255,255,255,0.2); color: #fff; }
        .sidebar .nav-link i { margin-left: 0.5rem; width: 20px; }
        .sidebar .nav-section {
            color: rgba(255,255,255,0.3);
            font-size: 0.65rem;
            padding: 0.5rem 1rem 0.2rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        /* ====== هدر بالا (فقط صفحات غیر داشبورد) ====== */
        .top-header {
            background: white;
            border-radius: 16px;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .top-header .brand-title { font-weight: 700; color: #065f46; font-size: 1rem; }
        .top-header .brand-title small {
            font-weight: 400; color: #6b7280;
            font-size: 0.75rem; display: block;
        }
        .top-header .user-info { display: flex; align-items: center; gap: 0.8rem; }
        .top-header .user-info .avatar {
            width: 40px; height: 40px; border-radius: 50%;
            background: #059669; display: flex; align-items: center;
            justify-content: center; color: #fff; font-weight: 700; font-size: 0.9rem;
        }
        
        /* ====== محتوای اصلی ====== */
        .main-content { padding: 1.5rem; flex: 1; }
        
        /* ====== عمومی ====== */
        .star-gold { color: #FFD700; }
        .star-gray { color: #ccc; }
        .badge-green { background: #059669; color: #fff; }
        
        @media (max-width: 768px) {
            .sidebar { min-height: auto; height: auto; }
            .top-header { flex-direction: column; text-align: center; }
        }
    </style>
    
    @stack('styles')
</head>
<body>

<div class="container-fluid p-0">
    <div class="row g-0">

        {{-- ====== سایدبار — فقط اگر صفحه سایدبار خودش ندارد ====== --}}
        @unless(View::hasSection('hide_default_header'))
        <div class="col-md-2 sidebar">
            <div class="brand">
                <h5><i class="fas fa-graduation-cap ml-1"></i> HRDC</h5>
                <small>سیستم مدیریت آموزش</small>
            </div>
            
            <div class="nav-section">منوی اصلی</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i> داشبورد
            </a>
            <a href="{{ route('admin.employees.index') }}" class="nav-link {{ request()->routeIs('admin.employees.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> پرسنل
            </a>
            <a href="{{ route('admin.trainings.index') }}" class="nav-link {{ request()->routeIs('admin.trainings.*') ? 'active' : '' }}">
                <i class="fas fa-book"></i> آموزش‌ها
            </a>
            <a href="{{ route('admin.classes.index') }}" class="nav-link {{ request()->routeIs('admin.classes.*') ? 'active' : '' }}">
                <i class="fas fa-chalkboard"></i> کلاس‌ها
            </a>
            <a href="{{ route('admin.instructors.index') }}" class="nav-link {{ request()->routeIs('admin.instructors.*') ? 'active' : '' }}">
                <i class="fas fa-chalkboard-teacher"></i> اساتید
            </a>
            
            <div class="nav-section">مدیریت</div>
            <a href="{{ route('admin.factories.index') }}" class="nav-link {{ request()->routeIs('admin.factories.*') ? 'active' : '' }}">
                <i class="fas fa-industry"></i> کارخانه‌ها
            </a>
            <a href="{{ route('admin.succession.index') }}" class="nav-link {{ request()->routeIs('admin.succession.*') ? 'active' : '' }}">
                <i class="fas fa-chart-line"></i> جانشین‌پروری
            </a>
            <a href="{{ route('admin.import.form') }}" class="nav-link {{ request()->routeIs('admin.import.*') ? 'active' : '' }}">
                <i class="fas fa-file-import"></i> وارد کردن اکسل
            </a>
            <a href="{{ route('admin.backups.index') }}" class="nav-link {{ request()->routeIs('admin.backups.*') ? 'active' : '' }}">
                <i class="fas fa-database"></i> بکاپ
            </a>
            
            @if(auth()->user() && auth()->user()->isSuperAdmin())
            <div class="nav-section">سیستم</div>
            <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="fas fa-users-cog"></i> کاربران
            </a>
            @endif
            
            <div class="nav-section" style="margin-top:1rem;">خروج</div>
            <a href="#" class="nav-link" onclick="event.preventDefault();document.getElementById('logout-form-layout').submit();">
                <i class="fas fa-sign-out-alt"></i> خروج
            </a>
            <form id="logout-form-layout" action="{{ route('logout') }}" method="POST" style="display:none">@csrf</form>
        </div>
        @endunless

        {{-- ====== محتوای اصلی ====== --}}
        <div class="{{ View::hasSection('hide_default_header') ? 'col-12' : 'col-md-10' }} main-content d-flex flex-column" style="min-height:100vh; padding: {{ View::hasSection('hide_default_header') ? '0' : '1.5rem' }};">

            {{-- هدر بالا — فقط صفحاتی که hide_default_header ندارند --}}
            @unless(View::hasSection('hide_default_header'))
            <div class="top-header">
                <div>
                    <span class="brand-title">
                        <i class="fas fa-graduation-cap ml-1" style="color:#059669"></i>
                        سیستم مدیریت آموزش HRDC
                        <small>{{ auth()->user()->nickname ?? auth()->user()->username ?? '' }}</small>
                    </span>
                </div>
                <div class="user-info">
                    <span style="font-size:0.8rem;color:#6b7280">
                        <i class="far fa-calendar-alt ml-1"></i>
                        {{ \Morilog\Jalali\Jalalian::now()->format('Y/m/d') }}
                    </span>
                    <div class="avatar">
                        @if(auth()->user()?->nickname)
                            {{ mb_substr(auth()->user()->nickname, 0, 2) }}
                        @elseif(auth()->user())
                            {{ mb_substr(auth()->user()->username, 0, 2) }}
                        @else
                            <i class="fas fa-user"></i>
                        @endif
                    </div>
                    <span style="font-size:0.8rem;font-weight:600;color:#1f2937">
                        @if(auth()->user()?->nickname) {{ auth()->user()->nickname }}
                        @elseif(auth()->user()) {{ auth()->user()->username }}
                        @else مهمان @endif
                    </span>
                </div>
            </div>
            @endunless

            {{-- پیام‌ها --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle ml-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-circle ml-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- محتوای صفحه --}}
            @yield('content')

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@stack('scripts')

<script>
    setTimeout(function() {
        document.querySelectorAll('.alert-dismissible').forEach(function(alert) {
            let btn = alert.querySelector('.btn-close');
            if(btn) btn.click();
        });
    }, 5000);
</script>

</body>
</html>