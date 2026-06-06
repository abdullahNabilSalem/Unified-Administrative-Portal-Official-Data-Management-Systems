<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>إنشاء حساب جديد | البوابة الإدارية الموحدة</title>
    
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
            padding: 2rem 1.5rem;
            position: relative;
        }

        /* Abstract geometric background shapes */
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
            pointer-events: none;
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
            pointer-events: none;
        }

        .register-container {
            width: 100%;
            max-width: 550px;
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

        .register-card {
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
            transform: rotate(15deg) scale(1.05);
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

        /* Form Layout */
        .form-grid {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        .form-group {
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
            margin-top: 1rem;
        }

        .btn-submit:hover {
            background-color: var(--gov-green-hover);
            transform: translateY(-1px);
            box-shadow: 0 6px 12px rgba(15, 81, 50, 0.25);
        }

        .btn-submit:active {
            transform: translateY(1px);
        }

        /* Login Redirect Link */
        .login-footer {
            margin-top: 2rem;
            text-align: center;
            font-size: 0.9rem;
            color: var(--text-secondary);
            border-top: 1px solid var(--border-color);
            padding-top: 1.5rem;
        }

        .login-link {
            color: var(--gov-green);
            text-decoration: none;
            font-weight: 700;
            transition: color 0.2s;
            margin-right: 0.25rem;
        }

        .login-link:hover {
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

    <div class="register-container">
        
        <div class="register-card">
            
            <div class="header-section">
                <div class="gov-emblem">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="8.5" cy="7" r="4"/>
                        <line x1="20" y1="8" x2="20" y2="14"/>
                        <line x1="23" y1="11" x2="17" y2="11"/>
                    </svg>
                </div>
                <h2 class="brand-title">البوابة الإدارية الموحدة</h2>
                <p class="brand-subtitle">إنشاء حساب إداري جديد للنظام</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="form-grid">
                @csrf

                <!-- Name Input Group -->
                <div class="form-group">
                    <label for="name" class="form-label">الاسم الكامل (ثنائي على الأقل)</label>
                    <div class="input-wrapper">
                        <input id="name" type="text" class="form-input @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="الاسم الكامل">
                        <div class="input-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </div>
                    </div>
                    @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Email Input Group -->
                <div class="form-group">
                    <label for="email" class="form-label">البريد الإلكتروني الرسمي</label>
                    <div class="input-wrapper ltr-input-wrapper">
                        <input id="email" type="email" class="form-input ltr-input @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="username@gov.sa">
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
                    <label for="password" class="form-label">كلمة المرور (لا تقل عن 8 خانات)</label>
                    <div class="input-wrapper">
                        <input id="password" type="password" class="form-input @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="••••••••">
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

                <!-- Confirm Password Input Group -->
                <div class="form-group">
                    <label for="password-confirm" class="form-label">تأكيد كلمة المرور</label>
                    <div class="input-wrapper">
                        <input id="password-confirm" type="password" class="form-input" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••">
                        <div class="input-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-submit">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="8.5" cy="7" r="4"/>
                    </svg>
                    <span>تسجيل الحساب الجديد</span>
                </button>
            </form>

            <!-- Login Redirect link -->
            <div class="login-footer">
                <span>لديك حساب بالفعل؟</span>
                <a class="login-link" href="{{ route('login') }}">تسجيل الدخول</a>
            </div>
            
        </div>
        
    </div>

</body>
</html>
