<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kids Education</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet"/>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Figtree', sans-serif;
            background: #f8faff;
            min-height: 100vh;
        }

        .auth-wrapper {
            min-height: 100vh;
            display: flex;
        }

        /* ── Left panel ─────────────────────────────── */
        .auth-panel-left {
            display: none;
            width: 50%;
            background: linear-gradient(135deg, #4f46e5 0%, #6d28d9 100%);
            position: relative;
            overflow: hidden;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 3rem;
        }
        @media (min-width: 1024px) {
            .auth-panel-left { display: flex; }
        }

        .auth-panel-left .blob {
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,0.06);
        }
        .auth-panel-left .blob-1 { width: 300px; height: 300px; top: -80px; right: -80px; }
        .auth-panel-left .blob-2 { width: 400px; height: 400px; bottom: -120px; left: -120px; }
        .auth-panel-left .blob-3 { width: 150px; height: 150px; top: 40%; right: 20%; background: rgba(139,92,246,0.3); }

        .brand-logo {
            width: 80px; height: 80px;
            background: rgba(255,255,255,0.18);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 1.5rem;
            backdrop-filter: blur(8px);
        }
        .brand-logo svg { width: 40px; height: 40px; color: #fff; stroke: #fff; }

        .brand-title {
            font-size: 2.25rem; font-weight: 700;
            color: #fff; letter-spacing: -0.5px;
            margin-bottom: 0.5rem;
        }
        .brand-subtitle {
            color: rgba(199,210,254,0.9);
            font-size: 1.05rem;
            margin-bottom: 2.5rem;
            text-align: center;
        }

        .feature-list { list-style: none; width: 100%; max-width: 280px; }
        .feature-list li {
            display: flex; align-items: center; gap: 0.75rem;
            margin-bottom: 1rem;
        }
        .feature-icon {
            width: 34px; height: 34px; flex-shrink: 0;
            background: rgba(255,255,255,0.15);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
        }
        .feature-icon svg { width: 16px; height: 16px; stroke: #fff; }
        .feature-list span { color: rgba(255,255,255,0.88); font-size: 0.875rem; font-weight: 500; }

        /* ── Right panel ─────────────────────────────── */
        .auth-panel-right {
            flex: 1;
            display: flex; align-items: center; justify-content: center;
            padding: 2rem 1.5rem;
            background: #f8faff;
        }

        .auth-card {
            width: 100%;
            max-width: 440px;
            background: #fff;
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 4px 24px rgba(79,70,229,0.08), 0 1px 4px rgba(0,0,0,0.04);
            border: 1px solid rgba(79,70,229,0.08);
        }

        /* Mobile logo */
        .mobile-logo {
            display: flex; align-items: center; gap: 0.75rem;
            margin-bottom: 1.75rem;
        }
        @media (min-width: 1024px) { .mobile-logo { display: none; } }

        .mobile-logo-icon {
            width: 42px; height: 42px;
            background: #4f46e5;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
        }
        .mobile-logo-icon svg { width: 22px; height: 22px; stroke: #fff; }
        .mobile-logo-text { font-size: 1.1rem; font-weight: 700; color: #1e1b4b; }

        /* ── Form elements ───────────────────────────── */
        .form-heading { font-size: 1.5rem; font-weight: 700; color: #111827; margin-bottom: 0.25rem; }
        .form-subheading { font-size: 0.875rem; color: #6b7280; margin-bottom: 1.75rem; }

        .field { margin-bottom: 1.1rem; }
        .field label {
            display: block;
            font-size: 0.8125rem; font-weight: 600;
            color: #374151; margin-bottom: 0.4rem;
        }
        .field label .req { color: #ef4444; margin-right: 2px; }
        .field label .opt { color: #9ca3af; font-weight: 400; }

        .input-wrap { position: relative; }

        .input-wrap .icon-left {
            position: absolute;
            right: 0.75rem; top: 50%; transform: translateY(-50%);
            width: 17px; height: 17px;
            color: #9ca3af; pointer-events: none;
            display: flex; align-items: center; justify-content: center;
        }
        .input-wrap .icon-left svg { width: 17px; height: 17px; stroke: #9ca3af; fill: none; }

        .input-wrap input {
            width: 100%;
            padding: 0.7rem 2.5rem 0.7rem 0.875rem;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-size: 0.875rem;
            color: #111827;
            background: #fafafa;
            outline: none;
            transition: border-color .15s, box-shadow .15s, background .15s;
            font-family: inherit;
        }
        .input-wrap input::placeholder { color: #d1d5db; }
        .input-wrap input:hover { border-color: #c7d2fe; background: #fff; }
        .input-wrap input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99,102,241,0.12);
            background: #fff;
        }
        .input-wrap input.is-error { border-color: #f87171; background: #fff5f5; }

        .btn-toggle-pw {
            position: absolute;
            left: 0.75rem; top: 50%; transform: translateY(-50%);
            background: none; border: none; cursor: pointer; padding: 0;
            color: #9ca3af; display: flex; align-items: center;
            transition: color .15s;
        }
        .btn-toggle-pw:hover { color: #6366f1; }
        .btn-toggle-pw svg { width: 16px; height: 16px; stroke: currentColor; fill: none; }

        .field-error { font-size: 0.75rem; color: #ef4444; margin-top: 0.3rem; }

        /* two columns */
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        @media (max-width: 520px) { .grid-2 { grid-template-columns: 1fr; } }

        /* strength */
        .strength-wrap { margin-top: 0.5rem; }
        .strength-bars { display: flex; gap: 4px; height: 4px; margin-bottom: 4px; }
        .strength-bars div { flex: 1; border-radius: 2px; background: #e5e7eb; transition: background .25s; }
        .strength-label { font-size: 0.7rem; }

        /* file upload */
        .file-drop {
            border: 2px dashed #e5e7eb;
            border-radius: 12px;
            padding: 1.25rem;
            text-align: center;
            cursor: pointer;
            transition: border-color .2s, background .2s;
            background: #fafafa;
        }
        .file-drop:hover { border-color: #6366f1; background: #eef2ff; }
        .file-drop.active { border-color: #10b981; background: #f0fdf4; }
        .file-drop svg { width: 28px; height: 28px; stroke: #9ca3af; margin: 0 auto 0.5rem; display: block; fill: none; }
        .file-drop p { font-size: 0.8125rem; color: #6b7280; font-weight: 500; }
        .file-drop small { font-size: 0.7rem; color: #9ca3af; }
        .file-preview { display: none; align-items: center; gap: 0.75rem; }
        .file-preview img { width: 44px; height: 44px; border-radius: 8px; object-fit: cover; border: 1px solid #e5e7eb; }
        .file-preview .preview-info p { font-size: 0.8125rem; font-weight: 600; color: #059669; margin: 0; }
        .file-preview .preview-info small { font-size: 0.7rem; color: #9ca3af; }
        .file-preview .chk svg { width: 18px; height: 18px; stroke: #10b981; fill: none; margin-right: auto; }

        /* alert */
        .alert-error {
            display: flex; gap: 0.625rem; align-items: flex-start;
            background: #fef2f2; border: 1px solid #fecaca;
            border-radius: 10px; padding: 0.875rem;
            margin-bottom: 1.25rem;
        }
        .alert-error svg { width: 18px; height: 18px; stroke: #ef4444; fill: none; flex-shrink: 0; margin-top: 1px; }
        .alert-error div { font-size: 0.8125rem; color: #b91c1c; }
        .alert-error ul { padding-right: 1rem; margin-top: 0.25rem; }
        .alert-error li { margin-bottom: 2px; }

        /* buttons */
        .btn-primary {
            width: 100%; padding: 0.75rem 1rem;
            background: #4f46e5; color: #fff;
            border: none; border-radius: 10px;
            font-size: 0.875rem; font-weight: 600;
            cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 0.5rem;
            transition: background .15s, box-shadow .15s, transform .1s;
            font-family: inherit;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(79,70,229,0.25);
        }
        .btn-primary:hover { background: #4338ca; box-shadow: 0 4px 12px rgba(79,70,229,0.3); }
        .btn-primary:active { transform: scale(0.99); }
        .btn-primary svg { width: 15px; height: 15px; stroke: #fff; fill: none; }

        .btn-secondary {
            width: 100%; padding: 0.75rem 1rem;
            background: #fff; color: #374151;
            border: 1.5px solid #e5e7eb; border-radius: 10px;
            font-size: 0.875rem; font-weight: 600;
            cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 0.5rem;
            transition: background .15s, border-color .15s;
            font-family: inherit;
            text-decoration: none;
        }
        .btn-secondary:hover { background: #f9fafb; border-color: #c7d2fe; }
        .btn-secondary svg { width: 15px; height: 15px; stroke: #6b7280; fill: none; }

        .divider { display: flex; align-items: center; gap: 0.75rem; margin: 0.75rem 0; }
        .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: #e5e7eb; }
        .divider span { font-size: 0.75rem; color: #9ca3af; font-weight: 500; }

        .form-footer { text-align: center; font-size: 0.8125rem; color: #6b7280; margin-top: 1.25rem; }
        .form-footer a { color: #4f46e5; font-weight: 600; text-decoration: none; }
        .form-footer a:hover { text-decoration: underline; }

        .terms { text-align: center; font-size: 0.7rem; color: #9ca3af; margin-top: 1rem; }
        .terms a { color: #6366f1; }
    </style>
</head>

<body>
<div class="auth-wrapper">

    {{-- ── Left branding panel ── --}}
    <div class="auth-panel-left">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>

        <div style="position:relative; z-index:1; text-align:center;">
            <div class="brand-logo">
                <svg fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>

            <h1 class="brand-title">Kids Education</h1>
            <p class="brand-subtitle">منصة تعليمية تفاعلية<br>لأطفالنا الصغار</p>

            <ul class="feature-list">
                <li>
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <span>محتوى تعليمي تفاعلي وممتع</span>
                </li>
                <li>
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                    </div>
                    <span>نظام نقاط وإنجازات مميز</span>
                </li>
                <li>
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <span>تقارير تقدم تفصيلية للأهل</span>
                </li>
            </ul>
        </div>
    </div>

    {{-- ── Right form panel ── --}}
    <div class="auth-panel-right">
        <div class="auth-card">

            {{-- Mobile logo --}}
            <div class="mobile-logo">
                <div class="mobile-logo-icon">
                    <svg fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <span class="mobile-logo-text">Kids Education</span>
            </div>

            {{ $slot }}
        </div>
    </div>

</div>
</body>
</html>