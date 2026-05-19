<x-guest-layout>

    <h2 class="form-heading">إنشاء حساب جديد ✨</h2>
    <p class="form-subheading">انضم إلينا وابدأ رحلة التعلم الممتعة</p>

    @if ($errors->any())
        <div class="alert-error">
            <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div>
                <strong>يرجى تصحيح الأخطاء التالية:</strong>
                <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
        @csrf

        {{-- Name --}}
        <div class="field">
            <label for="name">الاسم الكامل <span class="req">*</span></label>
            <div class="input-wrap">
                <span class="icon-left">
                    <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </span>
                <input id="name" type="text" name="name" value="{{ old('name') }}"
                       placeholder="أدخل اسمك الكامل" required autofocus autocomplete="name"
                       class="{{ $errors->has('name') ? 'is-error' : '' }}"/>
            </div>
            @error('name')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        {{-- Email --}}
        <div class="field">
            <label for="email">البريد الإلكتروني <span class="req">*</span></label>
            <div class="input-wrap">
                <span class="icon-left">
                    <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </span>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                       placeholder="your@email.com" required autocomplete="username"
                       class="{{ $errors->has('email') ? 'is-error' : '' }}"/>
            </div>
            @error('email')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        {{-- Passwords --}}
        <div class="grid-2">
            <div class="field">
                <label for="password">كلمة المرور <span class="req">*</span></label>
                <div class="input-wrap">
                    <span class="icon-left">
                        <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </span>
                    <input id="password" type="password" name="password"
                           placeholder="••••••••" required autocomplete="new-password"
                           oninput="checkStrength(this.value)"
                           class="{{ $errors->has('password') ? 'is-error' : '' }}" style="padding-left:2.25rem"/>
                    <button type="button" class="btn-toggle-pw" onclick="togglePw('password',this)" tabindex="-1">
                        <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </button>
                </div>
                <div class="strength-wrap" id="strength-wrap" style="display:none">
                    <div class="strength-bars">
                        <div id="sb1"></div><div id="sb2"></div>
                        <div id="sb3"></div><div id="sb4"></div>
                    </div>
                    <span class="strength-label" id="strength-label"></span>
                </div>
                @error('password')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div class="field">
                <label for="password_confirmation">تأكيد كلمة المرور <span class="req">*</span></label>
                <div class="input-wrap">
                    <span class="icon-left">
                        <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </span>
                    <input id="password_confirmation" type="password" name="password_confirmation"
                           placeholder="••••••••" required autocomplete="new-password"
                           style="padding-left:2.25rem"/>
                    <button type="button" class="btn-toggle-pw" onclick="togglePw('password_confirmation',this)" tabindex="-1">
                        <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </button>
                </div>
                @error('password_confirmation')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        </div>

        {{-- Profile photo --}}
        <div class="field">
            <label>الصورة الشخصية <span class="opt">(اختياري)</span></label>
            <div class="file-drop" id="drop-zone" onclick="document.getElementById('profile_image').click()">
                <div id="drop-placeholder">
                    <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <p>اضغط لرفع صورة</p>
                    <small>PNG ، JPG ، GIF — حتى 2MB</small>
                </div>
                <div class="file-preview" id="drop-preview">
                    <img id="prev-img" src="#" alt=""/>
                    <div class="preview-info">
                        <p id="prev-name"></p>
                        <small>انقر للتغيير</small>
                    </div>
                    <div class="chk">
                        <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                </div>
            </div>
            <input type="file" id="profile_image" name="profile_image" accept="image/*" class="hidden" onchange="handleFile(this)"/>
            <input type="file" name="payment_receipt" accept="image/*" class="hidden"/>
        </div>

        <button type="submit" class="btn-primary" style="margin-top:0.5rem">
            <svg viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            إنشاء الحساب
        </button>

        <p class="form-footer">
            لديك حساب؟ <a href="{{ route('login') }}">تسجيل الدخول</a>
        </p>
    </form>

    <script>
    function togglePw(id, btn) {
        const inp = document.getElementById(id);
        inp.type = inp.type === 'password' ? 'text' : 'password';
        btn.style.color = inp.type === 'text' ? '#6366f1' : '';
    }

    function checkStrength(val) {
        const wrap = document.getElementById('strength-wrap');
        const label = document.getElementById('strength-label');
        const ids = ['sb1','sb2','sb3','sb4'];
        const colors = ['#f87171','#fb923c','#facc15','#4ade80'];
        const labels = [
            ['ضعيفة جداً','color:#ef4444'],
            ['ضعيفة','color:#f97316'],
            ['جيدة','color:#ca8a04'],
            ['قوية','color:#16a34a'],
        ];
        if (!val) { wrap.style.display='none'; return; }
        wrap.style.display='block';
        let s=0;
        if(val.length>=8) s++;
        if(/[A-Z]/.test(val)) s++;
        if(/[0-9]/.test(val)) s++;
        if(/[^A-Za-z0-9]/.test(val)) s++;
        ids.forEach((id,i)=>{
            document.getElementById(id).style.background = i<s ? colors[s-1] : '#e5e7eb';
        });
        label.textContent = 'قوة كلمة المرور: '+(labels[s-1]?.[0]||'');
        label.style.cssText = labels[s-1]?.[1]||'';
    }

    function handleFile(input) {
        if(!input.files?.[0]) return;
        const zone = document.getElementById('drop-zone');
        const placeholder = document.getElementById('drop-placeholder');
        const preview = document.getElementById('drop-preview');
        const img = document.getElementById('prev-img');
        const name = document.getElementById('prev-name');
        const reader = new FileReader();
        reader.onload = e => {
            img.src = e.target.result;
            const n = input.files[0].name;
            name.textContent = n.length>22 ? n.slice(0,22)+'…' : n;
            placeholder.style.display='none';
            preview.style.display='flex';
            zone.classList.add('active');
        };
        reader.readAsDataURL(input.files[0]);
    }
    </script>

</x-guest-layout>