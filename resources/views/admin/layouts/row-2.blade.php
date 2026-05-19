<section class="content">
  <div class="container-fluid">

    {{-- Charts --}}
    <div class="row">
      <div class="col-md-6">
        <div class="card card-primary">
          <div class="card-header d-flex align-items-center justify-content-between">
            <h3 class="card-title mb-0"><i class="fas fa-chart-bar ml-2"></i>الدروس حسب القسم</h3>
            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
              <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
            </div>
          </div>
          <div class="card-body">
            <canvas id="lessonsBySectionChart" style="min-height:250px;height:250px;max-height:250px;max-width:100%"></canvas>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card card-primary">
          <div class="card-header d-flex align-items-center justify-content-between">
            <h3 class="card-title mb-0"><i class="fas fa-chart-pie ml-2"></i>توزيع أدوار المستخدمين</h3>
            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
              <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
            </div>
          </div>
          <div class="card-body">
            <canvas id="userRolesChart" style="min-height:250px;height:250px;max-height:250px;max-width:100%"></canvas>
          </div>
        </div>
      </div>

      <div class="col-md-12">
        <div class="card card-primary">
          <div class="card-header d-flex align-items-center justify-content-between">
            <h3 class="card-title mb-0"><i class="fas fa-chart-line ml-2"></i>النشاط الشهري (آخر 6 أشهر)</h3>
            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
              <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
            </div>
          </div>
          <div class="card-body">
            <canvas id="monthlyActivityChart" style="min-height:300px;height:300px;max-height:300px;max-width:100%"></canvas>
          </div>
        </div>
      </div>
    </div>

    {{-- Tables --}}
    <div class="row">
      <div class="col-md-6">
        <div class="card card-primary">
          <div class="card-header">
            <h3 class="card-title"><i class="fas fa-chalkboard-teacher ml-2"></i>أحدث الدروس</h3>
          </div>
          <div class="card-body p-0">
            <table class="table table-hover mb-0">
              <thead>
                <tr>
                  <th>عنوان الدرس</th>
                  <th>القسم</th>
                </tr>
              </thead>
              <tbody>
                @forelse($latestLessons as $lesson)
                  <tr>
                    <td>
                      <a href="{{ route('lessons.edit', $lesson->id) }}">{{ $lesson->Lesson_Title }}</a>
                    </td>
                    <td>
                      <span class="badge badge-light" style="background:#eef2ff;color:#4f46e5;font-weight:600;border-radius:6px;padding:4px 10px">
                        {{ $lesson->unit->section->Section_Title ?? 'غير محدد' }}
                      </span>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="2" class="text-center text-muted py-4">
                      <i class="fas fa-inbox fa-2x mb-2 d-block" style="color:#d1d5db"></i>
                      لا توجد دروس حتى الآن
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card card-primary">
          <div class="card-header">
            <h3 class="card-title"><i class="fas fa-clipboard-check ml-2"></i>أحدث الاختبارات</h3>
          </div>
          <div class="card-body p-0">
            <table class="table table-hover mb-0">
              <thead>
                <tr>
                  <th>عنوان الاختبار</th>
                  <th>القسم</th>
                </tr>
              </thead>
              <tbody>
                @forelse($latestQuizzes as $quiz)
                  <tr>
                    <td>
                      <a href="{{ route('quizzes.edit', $quiz->id) }}">{{ $quiz->Quiz_Title }}</a>
                    </td>
                    <td>
                      <span class="badge badge-light" style="background:#fdf4ff;color:#9333ea;font-weight:600;border-radius:6px;padding:4px 10px">
                        {{ $quiz->unit->section->Section_Title ?? 'غير محدد' }}
                      </span>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="2" class="text-center text-muted py-4">
                      <i class="fas fa-inbox fa-2x mb-2 d-block" style="color:#d1d5db"></i>
                      لا توجد اختبارات حتى الآن
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

{{-- Charts JS --}}
<script>
Chart.defaults.global.defaultFontFamily = "'Cairo', sans-serif";

new Chart(document.getElementById('lessonsBySectionChart'), {
  type: 'bar',
  data: {
    labels: @json(array_column($sectionsData, 'name')),
    datasets: [{
      label: 'عدد الدروس',
      data: @json(array_column($sectionsData, 'lesson_count')),
      backgroundColor: 'rgba(99,102,241,0.6)',
      borderColor: 'rgba(79,70,229,1)',
      borderWidth: 2,
      borderRadius: 6,
    }]
  },
  options: {
    responsive: true, maintainAspectRatio: false,
    scales: {
      y: { beginAtZero: true, ticks: { fontFamily: "'Cairo', sans-serif" } },
      x: { ticks: { fontFamily: "'Cairo', sans-serif" } }
    },
    legend: { labels: { fontFamily: "'Cairo', sans-serif" } }
  }
});

new Chart(document.getElementById('userRolesChart'), {
  type: 'doughnut',
  data: {
    labels: @json(array_keys($userRolesData)),
    datasets: [{
      data: @json(array_values($userRolesData)),
      backgroundColor: ['rgba(99,102,241,0.8)','rgba(20,184,166,0.8)','rgba(245,158,11,0.8)','rgba(244,63,94,0.8)'],
      borderWidth: 2, borderColor: '#fff',
    }]
  },
  options: {
    responsive: true, maintainAspectRatio: false,
    legend: { position: 'right', labels: { fontFamily: "'Cairo', sans-serif", padding: 16 } }
  }
});

new Chart(document.getElementById('monthlyActivityChart'), {
  type: 'line',
  data: {
    labels: @json(array_column($monthlyActivity, 'month')),
    datasets: [
      { label: 'دروس',      data: @json(array_column($monthlyActivity, 'lessons')),
        borderColor: 'rgba(99,102,241,1)', backgroundColor: 'rgba(99,102,241,0.1)',
        fill: true, borderWidth: 2, pointRadius: 4 },
      { label: 'اختبارات', data: @json(array_column($monthlyActivity, 'quizzes')),
        borderColor: 'rgba(244,63,94,1)', backgroundColor: 'rgba(244,63,94,0.1)',
        fill: true, borderWidth: 2, pointRadius: 4 },
      { label: 'مستخدمون', data: @json(array_column($monthlyActivity, 'new_users')),
        borderColor: 'rgba(20,184,166,1)', backgroundColor: 'rgba(20,184,166,0.1)',
        fill: true, borderWidth: 2, pointRadius: 4 }
    ]
  },
  options: {
    responsive: true, maintainAspectRatio: false,
    scales: {
      y: { beginAtZero: true },
      x: { ticks: { fontFamily: "'Cairo', sans-serif" } }
    },
    legend: { labels: { fontFamily: "'Cairo', sans-serif" } }
  }
});
</script>