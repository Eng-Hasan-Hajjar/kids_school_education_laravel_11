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
               class="img-circle elevation-2" alt="User Image"
               style="width:34px;height:34px;object-fit:cover">
        @else
          <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#6366f1,#a855f7);
                      display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:14px;
                      margin-right:8px">
            {{ mb_substr(auth()->user()->name, 0, 1) }}
          </div>
        @endif
      </div>
      <div class="info" style="padding-right: 8px">
        <a href="{{ route('profile.edit') }}" class="d-block" style="font-size:0.88rem;font-weight:700">
          {{ auth()->user()->name }}
        </a>
        <span class="text-muted" style="font-size:0.75rem">
          {{ auth()->user()->roles->pluck('name')->implode(', ') }}
        </span>
      </div>
    </div>

    <nav class="mt-1">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

        {{-- Dashboard --}}
        <li class="nav-item">
          <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="nav-icon fas fa-chart-pie"></i>
            <p>لوحة التحكم</p>
          </a>
        </li>

        {{-- Profile --}}
        <li class="nav-item">
          <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
            <i class="nav-icon fas fa-user-circle"></i>
            <p>ملفي الشخصي</p>
          </a>
        </li>

        @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('manager'))

          {{-- Section label --}}
          <li class="nav-header" style="color:rgba(199,210,254,0.5);font-size:0.7rem;font-weight:700;padding:10px 16px 4px;letter-spacing:1px">
            المحتوى التعليمي
          </li>

          <li class="nav-item">
            <a href="{{ route('sections.index') }}" class="nav-link {{ request()->routeIs('sections.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-book-open"></i>
              <p>الأقسام</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('units.index') }}" class="nav-link {{ request()->routeIs('units.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-layer-group"></i>
              <p>الوحدات</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('lessons.index') }}" class="nav-link {{ request()->routeIs('lessons.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-chalkboard-teacher"></i>
              <p>الدروس</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('contents.index') }}" class="nav-link {{ request()->routeIs('contents.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-file-alt"></i>
              <p>المحتوى</p>
            </a>
          </li>

          <li class="nav-header" style="color:rgba(199,210,254,0.5);font-size:0.7rem;font-weight:700;padding:10px 16px 4px;letter-spacing:1px">
            الاختبارات
          </li>

          <li class="nav-item">
            <a href="{{ route('quizzes.index') }}" class="nav-link {{ request()->routeIs('quizzes.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-clipboard-check"></i>
              <p>الاختبارات</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('questions.index') }}" class="nav-link {{ request()->routeIs('questions.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-question-circle"></i>
              <p>الأسئلة</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('answers.index') }}" class="nav-link {{ request()->routeIs('answers.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-check-double"></i>
              <p>الإجابات</p>
            </a>
          </li>

        @endif

        @if(auth()->user()->hasRole('admin'))
          <li class="nav-header" style="color:rgba(199,210,254,0.5);font-size:0.7rem;font-weight:700;padding:10px 16px 4px;letter-spacing:1px">
            الإدارة
          </li>
          <li class="nav-item">
            <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-users-cog"></i>
              <p>المستخدمون</p>
            </a>
          </li>
        @endif

        {{-- Logout --}}
        <li class="nav-header" style="color:rgba(199,210,254,0.5);font-size:0.7rem;font-weight:700;padding:10px 16px 4px"></li>
        <li class="nav-item">
          <a class="nav-link text-danger" href="{{ route('logout') }}"
             onclick="event.preventDefault(); document.getElementById('side-logout-form').submit();">
            <i class="nav-icon fas fa-sign-out-alt" style="color:#f87171"></i>
            <p style="color:#f87171">تسجيل الخروج</p>
          </a>
          <form id="side-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
        </li>

      </ul>
    </nav>
  </div>
</aside>