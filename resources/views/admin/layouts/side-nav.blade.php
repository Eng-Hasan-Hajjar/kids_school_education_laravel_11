<aside class="main-sidebar elevation-3">

  {{-- Brand --}}
  <a href="{{ route('dashboard') }}" class="brand-link">
    <div class="brand-logo-wrap">
      <i class="fas fa-graduation-cap"></i>
    </div>
    <span class="brand-text">براعم</span>
  </a>

  <div class="sidebar">

    {{-- User panel --}}
    <div class="user-panel mt-3 pb-3 mb-2 d-flex align-items-center">
      <div class="image">
        @if(auth()->user()->profile_image)
          <img src="{{ asset('storage/' . auth()->user()->profile_image) }}"
               class="img-circle elevation-2" alt=""
               style="width:34px;height:34px;object-fit:cover">
        @else
          <div style="width:34px;height:34px;border-radius:50%;
                      background:linear-gradient(135deg,#6366f1,#a855f7);
                      display:flex;align-items:center;justify-content:center;
                      color:#fff;font-weight:700;font-size:14px">
            {{ mb_substr(auth()->user()->name, 0, 1) }}
          </div>
        @endif
      </div>
      <div class="info">
        <a href="{{ route('profile.edit') }}" class="d-block"
           style="font-size:0.88rem;font-weight:700">
          {{ auth()->user()->name }}
        </a>
        <span class="text-muted" style="font-size:0.75rem">
          {{ auth()->user()->roles->pluck('name')->implode(', ') }}
        </span>
      </div>
    </div>

    {{-- Navigation ── --}}
    <nav class="mt-1">
      <ul class="nav nav-pills nav-sidebar flex-column"
          data-widget="treeview" role="menu" data-accordion="false">

        {{-- لوحة التحكم --}}
        <li class="nav-item">
          <a href="{{ route('dashboard') }}"
             class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <p>لوحة التحكم</p>
            <i class="nav-icon fas fa-chart-pie"></i>
          </a>
        </li>

        {{-- ملفي الشخصي --}}
        <li class="nav-item">
          <a href="{{ route('profile.edit') }}"
             class="nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
            <p>ملفي الشخصي</p>
            <i class="nav-icon fas fa-user-circle"></i>
          </a>
        </li>

        @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('manager'))

          <li class="nav-header">المحتوى التعليمي</li>

          <li class="nav-item">
            <a href="{{ route('sections.index') }}"
               class="nav-link {{ request()->routeIs('sections.*') ? 'active' : '' }}">
              <p>الأقسام</p>
              <i class="nav-icon fas fa-book-open"></i>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ route('units.index') }}"
               class="nav-link {{ request()->routeIs('units.*') ? 'active' : '' }}">
              <p>الوحدات</p>
              <i class="nav-icon fas fa-layer-group"></i>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ route('lessons.index') }}"
               class="nav-link {{ request()->routeIs('lessons.*') ? 'active' : '' }}">
              <p>الدروس</p>
              <i class="nav-icon fas fa-chalkboard-teacher"></i>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ route('contents.index') }}"
               class="nav-link {{ request()->routeIs('contents.*') ? 'active' : '' }}">
              <p>المحتوى</p>
              <i class="nav-icon fas fa-file-alt"></i>
            </a>
          </li>

          <li class="nav-header">الاختبارات</li>

          <li class="nav-item">
            <a href="{{ route('quizzes.index') }}"
               class="nav-link {{ request()->routeIs('quizzes.*') ? 'active' : '' }}">
              <p>الاختبارات</p>
              <i class="nav-icon fas fa-clipboard-check"></i>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ route('questions.index') }}"
               class="nav-link {{ request()->routeIs('questions.*') ? 'active' : '' }}">
              <p>الأسئلة</p>
              <i class="nav-icon fas fa-question-circle"></i>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ route('answers.index') }}"
               class="nav-link {{ request()->routeIs('answers.*') ? 'active' : '' }}">
              <p>الإجابات</p>
              <i class="nav-icon fas fa-check-double"></i>
            </a>
          </li>

        @endif

        @if(auth()->user()->hasRole('admin'))

          <li class="nav-header">الإدارة</li>

          <li class="nav-item">
            <a href="{{ route('users.index') }}"
               class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
              <p>المستخدمون</p>
              <i class="nav-icon fas fa-users-cog"></i>
            </a>
          </li>

        @endif

        {{-- فاصل --}}
        <li class="nav-header" style="margin-top:auto"></li>

        {{-- تسجيل الخروج --}}
        <li class="nav-item">
          <a class="nav-link" href="{{ route('logout') }}"
             style="color:#f87171 !important"
             onclick="event.preventDefault();
                      document.getElementById('side-logout-form').submit();">
            <p style="color:#f87171">تسجيل الخروج</p>
            <i class="nav-icon fas fa-sign-out-alt" style="color:#f87171"></i>
          </a>
          <form id="side-logout-form" action="{{ route('logout') }}"
                method="POST" class="d-none">@csrf</form>
        </li>

      </ul>
    </nav>
  </div>
</aside>