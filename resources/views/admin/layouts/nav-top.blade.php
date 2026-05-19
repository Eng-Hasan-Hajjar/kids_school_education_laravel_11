<nav class="main-header navbar navbar-expand navbar-white navbar-light" style="right:250px;left:0;margin-right:0">
  
  {{-- Right: toggle + links --}}
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#" role="button">
        <i class="fas fa-bars"></i>
      </a>
    </li>
    <li class="nav-item d-none d-sm-inline-block">
      <a href="{{ route('dashboard') }}" class="nav-link">
        <i class="fas fa-home ml-1"></i> الرئيسية
      </a>
    </li>
    @if(auth()->user()->hasRole('admin'))
      <li class="nav-item d-none d-sm-inline-block">
        <a href="{{ route('users.index') }}" class="nav-link">
          <i class="fas fa-users ml-1"></i> المستخدمون
        </a>
      </li>
    @endif
  </ul>

  {{-- Left: fullscreen + logout --}}
  <ul class="navbar-nav mr-auto">
    <li class="nav-item">
      <a class="nav-link" data-widget="fullscreen" href="#" role="button" title="ملء الشاشة">
        <i class="fas fa-expand-arrows-alt"></i>
      </a>
    </li>

    {{-- User badge --}}
    <li class="nav-item d-flex align-items-center px-2" style="gap:8px">
      @if(auth()->user()->profile_image)
        <img src="{{ asset('storage/' . auth()->user()->profile_image) }}"
             style="width:32px;height:32px;border-radius:50%;object-fit:cover;border:2px solid #e0e7ff" alt="">
      @else
        <div style="width:32px;height:32px;border-radius:50%;background:#4f46e5;
                    display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:13px">
          {{ mb_substr(auth()->user()->name, 0, 1) }}
        </div>
      @endif
      <span style="font-size:0.85rem;font-weight:600;color:#374151">{{ auth()->user()->name }}</span>
    </li>

    <li class="nav-item">
      <a class="nav-link text-danger fw-bold" href="{{ route('logout') }}"
         onclick="event.preventDefault(); document.getElementById('top-logout-form').submit();"
         title="تسجيل الخروج">
        <i class="fas fa-sign-out-alt"></i>
        <span class="d-none d-md-inline mr-1">خروج</span>
      </a>
      <form id="top-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
    </li>
  </ul>
</nav>