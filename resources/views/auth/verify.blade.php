<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>تأكيد الحساب | البوابة الإدارية الموحدة</title>
    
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
            position: relative;
        }

        /* Abstract background shapes */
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

        .verify-container {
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

        .verify-card {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 16px;
            border-top: 5px solid var(--gov-gold);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            padding: 2.5rem;
            position: relative;
            text-align: center;
        }

        .header-section {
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
            transform: scale(1.05);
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

        .verify-content {
            font-size: 1rem;
            color: var(--text-secondary);
            line-height: 1.8;
            margin-bottom: 2rem;
            text-align: justify;
            text-align-last: center;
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

        /* Alert Box */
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

        .alert-success {
            background-color: #d1e7dd;
            border-color: #badbcc;
            color: #0f5132;
        }

        /* Back to login footer or manual check */
        .logout-footer {
            margin-top: 2rem;
            text-align: center;
            font-size: 0.9rem;
            color: var(--text-secondary);
            border-top: 1px solid var(--border-color);
            padding-top: 1.5rem;
        }

        .logout-link {
            color: var(--danger);
            text-decoration: none;
            font-weight: 700;
            transition: color 0.2s;
            margin-right: 0.25rem;
        }

        .logout-link:hover {
            color: #bd2130;
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="verify-container">
        
        <div class="verify-card">
            
            <div class="header-section">
                <div class="gov-emblem">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                        <polyline points="22,6 12,13 2,6"/>
                    </svg>
                </div>
                <h2 class="brand-title">تفعيل الحساب الإداري</h2>
                <p class="brand-subtitle">التحقق من البريد الإلكتروني الرسمي</p>
            </div>

            <!-- Resend Alert Success Message -->
            @if (session('resent'))
                <div class="alert alert-success" role="alert">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                    <span>
                        تم إرسال رابط تفعيل جديد إلى عنوان بريدك الإلكتروني المسجل لدينا.
                    </span>
                </div>
            @endif

            <div class="verify-content">
                قبل المتابعة وتصفح لوحة البيانات والتعاميم، يرجى مراجعة بريدك الإلكتروني والضغط على رابط التفعيل المرسل إليك. إذا لم تستلم الرسالة في البريد الوارد أو المهملات، يمكنك طلب رابط بديل عن طريق الضغط على الزر أدناه.
            </div>

            <!-- Resend Request Form -->
            <form class="d-inline" method="POST" action="{{ route('verification.resend') }}">
                @csrf
                <button type="submit" class="btn-submit">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="23 4 23 10 17 10"/>
                        <path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/>
                    </svg>
                    <span>إرسال رابط تفعيل جديد</span>
                </button>
            </form>

            <!-- Logout Link to allow logging out from verification wall -->
            <div class="logout-footer">
                <span>هل ترغب في الخروج؟</span>
                <a class="logout-link" href="{{ route('logout') }}" 
                   onclick="event.preventDefault(); document.getElementById('verify-logout-form').submit();">
                    تسجيل الخروج من الحساب
                </a>
                <form id="verify-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
            
        </div>
        
    </div>

</body>
</html>
