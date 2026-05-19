<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2 align-items-center">
      <div class="col-sm-6">
        <h1 style="font-size:1.4rem;font-weight:700;color:#1e1b4b">
          <i class="fas fa-chart-pie ml-2" style="color:#4f46e5"></i>
          لوحة التحكم
        </h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-left" style="background:transparent;padding:0">
          <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" style="color:#4f46e5">الرئيسية</a></li>
          <li class="breadcrumb-item active">نظرة عامة</li>
        </ol>
      </div>
    </div>
  </div>
</section>

<section class="content">
  <div class="container-fluid">

    {{-- ── Stats row ── --}}
    <div class="row">

      <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box ib-indigo">
          <span class="info-box-icon"><i class="fas fa-users"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">إجمالي المستخدمين</span>
            <span class="info-box-number">{{ $totalUsers }}</span>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box ib-teal">
          <span class="info-box-icon"><i class="fas fa-book-open"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">الأقسام</span>
            <span class="info-box-number">{{ $totalSections }}</span>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box ib-green">
          <span class="info-box-icon"><i class="fas fa-layer-group"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">الوحدات</span>
            <span class="info-box-number">{{ $totalUnits }}</span>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box ib-blue">
          <span class="info-box-icon"><i class="fas fa-chalkboard-teacher"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">الدروس</span>
            <span class="info-box-number">{{ $totalLessons }}</span>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box ib-rose">
          <span class="info-box-icon"><i class="fas fa-clipboard-check"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">الاختبارات</span>
            <span class="info-box-number">{{ $totalQuizzes }}</span>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box ib-purple">
          <span class="info-box-icon"><i class="fas fa-question-circle"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">الأسئلة</span>
            <span class="info-box-number">{{ $totalQuestions }}</span>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box ib-cyan">
          <span class="info-box-icon"><i class="fas fa-check-double"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">الإجابات</span>
            <span class="info-box-number">{{ $totalAnswers }}</span>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box ib-amber">
          <span class="info-box-icon"><i class="fas fa-user-plus"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">مستخدمو الشهر</span>
            <span class="info-box-number">{{ $monthlyUsers }}</span>
          </div>
        </div>
      </div>

    </div>
    {{-- /.row stats --}}

  </div>
</section>