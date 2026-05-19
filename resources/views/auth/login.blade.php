<x-guest-layout>

    <h2 class="form-heading">مرحباً بعودتك 👋</h2>
    <p class="form-subheading">سجّل دخولك للمتابعة إلى منصتك</p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    @if ($errors->any())
        <div class="alert-error">
            <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div>{{ $errors->first() }}</div>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- Email --}}
        <div class="field">
            <label for="email">البريد الإلكتروني</label>
            <div class="input-wrap">
                <span class="icon-left">
                    <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </span>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                       placeholder="your@email.com" required autofocus autocomplete="username"
                       class="{{ $errors->has('email') ? 'is-error' : '' }}"/>
            </div>
            @error('email')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        {{-- Password --}}
        <div class="field">
            <label for="password">كلمة المرور</label>
            <div class="input-wrap">
                <span class="icon-left">
                    <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </span>
                <input id="password" type="password" name="password"
                       placeholder="••••••••" required autocomplete="current-password"
                       class="{{ $errors->has('password') ? 'is-error' : '' }}" style="padding-left:2.25rem"/>
                <button type="button" class="btn-toggle-pw" onclick="togglePw('password',this)" tabindex="-1">
                    <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </button>
            </div>
            @error('password')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        {{-- Login --}}
        <button type="submit" class="btn-primary" style="margin-top:1.25rem">
            <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14"/></svg>
            تسجيل الدخول
        </button>

        <div class="divider"><span>أو</span></div>

        <a href="{{ route('register') }}" class="btn-secondary">
            <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            إنشاء حساب جديد
        </a>

        <p class="terms">
            بتسجيل دخولك توافق على
            <a href="#">شروط الاستخدام</a> و <a href="#">سياسة الخصوصية</a>
        </p>
    </form>

    <script>
    function togglePw(id, btn) {
        const inp = document.getElementById(id);
        inp.type = inp.type === 'password' ? 'text' : 'password';
        btn.style.color = inp.type === 'text' ? '#6366f1' : '';
    }
    </script>

</x-guest-layout>