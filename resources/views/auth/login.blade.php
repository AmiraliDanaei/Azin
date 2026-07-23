<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ورود به سیستم | HRDC</title>
    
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
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, var(--dark-green) 0%, var(--primary-green) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        /* کارت لاگین */
        .login-card {
            background: white;
            border-radius: 24px;
            padding: 2rem 2rem 2.5rem 2rem;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: transform 0.3s ease;
        }

        .login-card:hover {
            transform: translateY(-5px);
        }

        /* هدر کارت */
        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .login-header .logo-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--light-green) 0%, var(--primary-green) 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem auto;
        }

        .login-header .logo-icon i {
            font-size: 2.2rem;
            color: white;
        }

        .login-header h2 {
            color: var(--text-dark);
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: 0.3rem;
        }

        .login-header p {
            color: var(--text-light);
            font-size: 0.85rem;
        }

        /* فرم */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: var(--text-dark);
            font-size: 0.85rem;
            margin-bottom: 0.5rem;
        }

        .form-group label i {
            color: var(--primary-green);
            margin-left: 0.5rem;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
            font-size: 1rem;
        }

        .form-control {
            width: 100%;
            padding: 0.8rem 2.5rem 0.8rem 1rem;
            border: 1.5px solid #e5e7eb;
            border-radius: 12px;
            font-size: 0.9rem;
            transition: all 0.2s;
            background: var(--bg-light);
        }

        .form-control:focus {
            border-color: var(--primary-green);
            outline: none;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.1);
            background: white;
        }

        /* دکمه ورود */
        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
            color: white;
            border: none;
            padding: 0.8rem;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.3s;
            cursor: pointer;
            margin-top: 0.5rem;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(5, 150, 105, 0.3);
        }

        /* دکمه عضو نیستم */
        .register-link {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #f3f4f6;
        }

        .register-link a {
            color: var(--primary-green);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.2s;
        }

        .register-link a:hover {
            color: var(--dark-green);
            text-decoration: underline;
        }

        /* خطاها */
        .alert-error {
            background: #fee2e2;
            color: #dc2626;
            border-radius: 12px;
            padding: 0.7rem 1rem;
            font-size: 0.8rem;
            margin-bottom: 1.5rem;
            border-right: 3px solid #dc2626;
        }

        /* فوتر */
        .login-footer {
            text-align: center;
            margin-top: 1.5rem;
        }

        .login-footer small {
            color: var(--text-light);
            font-size: 0.7rem;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="login-header">
        <div class="logo-icon">
            <i class="fas fa-id-card"></i>
        </div>
        <h2>فرم ورود</h2>
        <p>لطفاً اطلاعات خود را وارد کنید</p>
    </div>

    @if($errors->any())
        <div class="alert-error">
            <i class="fas fa-exclamation-triangle ml-1"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        
        <div class="form-group">
            <label>
                <i class="fas fa-user"></i>
                نام کاربری
            </label>
            <div class="input-wrapper">
                <i class="fas fa-user"></i>
                <input type="text" name="username" class="form-control" value="{{ old('username') }}" required autofocus placeholder="نام کاربری خود را وارد کنید">
            </div>
        </div>

        <div class="form-group">
            <label>
                <i class="fas fa-lock"></i>
                کلمه عبور
            </label>
            <div class="input-wrapper">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" class="form-control" required placeholder="کلمه عبور خود را وارد کنید">
            </div>
        </div>

        <button type="submit" class="btn-login">
            <i class="fas fa-sign-in-alt ml-1"></i>
            ثبت اطلاعات
        </button>
    </form>

    <div class="register-link">
        <a href="#">
            <i class="fas fa-user-plus ml-1"></i>
            عضو هستم!
        </a>
    </div>

    <div class="login-footer">
        <small>سیستم جامع مدیریت آموزش HRDC</small>
    </div>
</div>

</body>
</html>