<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>تسجيل الدخول | البوابة الإدارية الموحدة</title>
    
    <!-- Google Fonts: Tajawal -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --gov-navy: #0f172a;
            --gov-navy-light: #1e293b;
            --gov-green: #0f5132;
            --gov-green-hover: #0c4228;
            --gov-gold: #b45309;
            --gov-gold-light: #fef3c7;
            --bg-base: #f8fafc;
            --card-bg: #ffffff;
            --border-color: #e2e8f0;
            --text-main: #1e293b;
            --text-secondary: #475569;
            --text-muted: #64748b;
            --danger: #dc3545;
            --success: #198754;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Tajawal', sans-serif;
        }

        body {
            background: radial-gradient(circle at 50% 50%, var(--gov-navy-light) 0%, var(--gov-navy) 100%);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            overflow: hidden;
            position: relative;
        }

        /* Abstract geometric shapes for visual richness */
        body::before {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(180, 83, 9, 0.08) 0%, transparent 70%);
            top: -200px;
            right: -200px;
            z-index: 1;
        }

        body::after {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(15, 81, 50, 0.1) 0%, transparent 70%);
            bottom: -150px;
            left: -150px;
            z-index: 1;
        }

        .login-container {
            width: 100%;
            max-width: 500px;
            z-index: 10;
            animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-card {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 16px;
            border-top: 5px solid var(--gov-gold);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            padding: 2.5rem;
            position: relative;
        }

        .header-section {
            text-align: center;
            margin-bottom: 2rem;
        }

        .gov-emblem {
            width: 68px;
            height: 68px;
            background-color: var(--bg-base);
            border: 2.5px solid var(--gov-gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gov-gold);
            margin: 0 auto 1.25rem;
            box-shadow: 0 4px 10px rgba(180, 83, 9, 0.15);
            transition: transform 0.3s ease;
        }

        .gov-emblem:hover {
            transform: rotate(15px) scale(1.05);
        }

        .brand-title {
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--gov-navy);
            margin-bottom: 0.35rem;
        }

        .brand-subtitle {
            font-size: 0.85rem;
            color: var(--text-muted);
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        /* Form Controls */
        .form-group {
            margin-bottom: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            text-align: right;
        }

        .form-label {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--gov-navy-light);
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            right: 1rem;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            pointer-events: none;
        }

        .form-input {
            width: 100%;
            background-color: #ffffff;
            border: 1.5px solid var(--border-color);
            border-radius: 8px;
            color: var(--text-main);
            font-size: 0.95rem;
            outline: none;
            padding: 0.85rem 3rem 0.85rem 1rem;
            transition: all 0.3s ease;
        }

        .form-input:focus {
            border-color: var(--gov-green);
            box-shadow: 0 0 0 4px rgba(15, 81, 50, 0.12);
        }

        /* Checkbox & Forgot Password Link */
        .options-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.75rem;
            font-size: 0.85rem;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            user-select: none;
        }

        .remember-checkbox {
            width: 16px;
            height: 16px;
            accent-color: var(--gov-green);
            cursor: pointer;
        }

        .forgot-link {
            color: var(--gov-gold);
            text-decoration: none;
            font-weight: 700;
            transition: color 0.2s;
        }

        .forgot-link:hover {
            color: #d97706;
            text-decoration: underline;
        }

        /* Button styling */
        .btn-submit {
            width: 100%;
            background-color: var(--gov-green);
            color: #ffffff;
            border: none;
            border-radius: 8px;
            padding: 0.9rem;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(15, 81, 50, 0.15);
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }

        .btn-submit:hover {
            background-color: var(--gov-green-hover);
            transform: translateY(-1px);
            box-shadow: 0 6px 12px rgba(15, 81, 50, 0.25);
        }

        .btn-submit:active {
            transform: translateY(1px);
        }

        /* Alerts & Warnings */
        .alert {
            border-radius: 8px;
            padding: 0.85rem 1rem;
            font-size: 0.88rem;
            font-weight: 500;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-align: right;
            border: 1px solid transparent;
        }

        .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c2c7;
            color: #842029;
        }

        .alert-success {
            background-color: #d1e7dd;
            border-color: #badbcc;
            color: #0f5132;
        }

        /* Register Footer Link */
        .register-footer {
            margin-top: 2rem;
            text-align: center;
            font-size: 0.9rem;
            color: var(--text-secondary);
            border-top: 1px solid var(--border-color);
            padding-top: 1.5rem;
        }

        .register-link {
            color: var(--gov-green);
            text-decoration: none;
            font-weight: 700;
            transition: color 0.2s;
            margin-right: 0.25rem;
        }

        .register-link:hover {
            color: var(--gov-green-hover);
            text-decoration: underline;
        }

        /* Form Validation Errors styling */
        .invalid-feedback {
            color: var(--danger);
            font-size: 0.8rem;
            font-weight: 700;
            margin-top: 0.25rem;
        }

        .is-invalid {
            border-color: var(--danger) !important;
        }

        .is-invalid:focus {
            box-shadow: 0 0 0 4px rgba(220, 53, 69, 0.12) !important;
        }

        /* Utility style for LTR elements like emails */
        .ltr-input {
            direction: ltr;
            text-align: left;
            padding: 0.85rem 1rem 0.85rem 3rem;
        }

        .ltr-input-wrapper .input-icon {
            right: auto;
            left: 1rem;
        }
    </style>
</head>
<body>

    <div class="login-container">
        
        <div class="login-card">
            
            <div class="header-section">
                <div class="gov-emblem">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                </div>
                <h2 class="brand-title">البوابة الإدارية الموحدة</h2>
                <p class="brand-subtitle">نظام تسجيل الدخول الآمن للأعضاء</p>
            </div>

            <!-- Display Logout Success / Other Status Messages -->
            @if (session('status'))
                <div class="alert alert-success" role="alert">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                    <span>
                        {{ session('status') == 'Logged out successfully.' ? 'تم تسجيل خروجك بنجاح وأمان.' : session('status') }}
                    </span>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Input Group -->
                <div class="form-group">
                    <label for="email" class="form-label">البريد الإلكتروني الرسمي</label>
                    <div class="input-wrapper ltr-input-wrapper">
                        <input id="email" type="email" class="form-input ltr-input @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="username@gov.sa">
                        <div class="input-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                        </div>
                    </div>
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Password Input Group -->
                <div class="form-group">
                    <label for="password" class="form-label">كلمة المرور الخاصة بالحساب</label>
                    <div class="input-wrapper">
                        <input id="password" type="password" class="form-input @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="••••••••">
                        <div class="input-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                        </div>
                    </div>
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Remember Me & Forgot Password link -->
                <div class="options-row">
                    <label class="remember-me" for="remember">
                        <input class="remember-checkbox" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <span>تذكرني على هذا الجهاز</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="forgot-link" href="{{ route('password.request') }}">
                            نسيت كلمة المرور؟
                        </a>
                    @endif
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-submit">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                        <polyline points="10 17 15 12 10 7"></polyline>
                        <line x1="15" y1="12" x2="3" y2="12"></line>
                    </svg>
                    <span>دخول النظام الإداري</span>
                </button>
            </form>

            <!-- Registration Redirect link -->
            <div class="register-footer">
                <span>ليس لديك حساب صلاحية؟</span>
                <a class="register-link" href="{{ route('register') }}">إنشاء حساب جديد</a>
            </div>
            
        </div>
        
    </div>

</body>
</html>
