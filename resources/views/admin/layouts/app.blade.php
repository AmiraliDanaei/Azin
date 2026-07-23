<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'سیستم مدیریت پرسنل')</title>
    
    <!-- Bootstrap 5 RTL -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts - Vazir -->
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

        * {
            font-family: 'Vazir', sans-serif;
        }

        body {
            background-color: var(--bg-light);
        }

        /* Sidebar Styles */
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #1e2b3c, #0f1a24);
            color: white;
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            transition: all 0.3s;
        }

        .sidebar .nav-link:hover {
            background-color: rgba(255,255,255,0.1);
            color: white;
        }

        .sidebar .nav-link.active {
            background-color: var(--primary-green);
            color: white;
            border-radius: 8px;
        }

        .sidebar .nav-link i {
            margin-left: 10px;
            width: 20px;
        }

        .main-content {
            padding: 20px;
        }

        /* Welcome Header */
        .welcome-header {
            background: linear-gradient(135deg, var(--dark-green) 0%, var(--primary-green) 100%);
            padding: 1.5rem 2rem;
            border-radius: 16px;
            color: white;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 20px rgba(5, 150, 105, 0.25);
        }

        /* دکمه سبز */
        .btn-green {
            background: var(--primary-green);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 500;
            text-decoration: none;
            display: inline-block;
        }

        .btn-green:hover {
            background: var(--dark-green);
            color: white;
        }

        /* Alerts */
        .alert-success {
            background-color: #d1fae5;
            color: var(--primary-green);
            border: none;
            border-radius: 12px;
        }

        .alert-danger {
            background-color: #fee2e2;
            color: #dc2626;
            border: none;
            border-radius: 12px;
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0 sidebar">
                <div class="text-center py-4">
                    <h5 class="mb-0">HRDC</h5>
                    <small>سیستم مدیریت پرسنل</small>
                </div>
                <hr class="bg-secondary">
                <nav class="nav flex-column">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i> داشبورد
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.employees.*') ? 'active' : '' }}" href="{{ route('admin.employees.index') }}">
                        <i class="fas fa-users"></i> مدیریت پرسنل
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.trainings.*') ? 'active' : '' }}" href="{{ route('admin.trainings.index') }}">
                        <i class="fas fa-graduation-cap"></i> مدیریت آموزش‌ها
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.instructors.*') ? 'active' : '' }}" href="{{ route('admin.instructors.index') }}">
                        <i class="fas fa-chalkboard-teacher"></i> مدیریت اساتید
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.factories.*') ? 'active' : '' }}" href="{{ route('admin.factories.index') }}">
                        <i class="fas fa-factory"></i> مدیریت کارخانه‌ها
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.succession.*') ? 'active' : '' }}" href="{{ route('admin.succession.index') }}">
                        <i class="fas fa-chart-line"></i> جانشین‌پروری
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.import.*') ? 'active' : '' }}" href="{{ route('admin.import.form') }}">
                        <i class="fas fa-file-import"></i> وارد کردن از اکسل
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                        <i class="fas fa-users-cog"></i> مدیریت کاربران
                    </a>
                    <hr class="bg-secondary">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="nav-link w-100 text-start" style="background: none; border: none; cursor: pointer;">
                            <i class="fas fa-sign-out-alt"></i> خروج
                        </button>
                    </form>
                </nav>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @yield('content')
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>