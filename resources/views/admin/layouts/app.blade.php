<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>براعم | لوحة التحكم</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap">
  <link rel="stylesheet" href="{{ asset('admin/plugins/fontawesome-free/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('admin/plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">
  <link rel="stylesheet" href="{{ asset('admin/dist/css/adminlte.min.css') }}">

  <style>
    /* ── خط عربي ── */
    body, .navbar, .sidebar, .brand-text, .nav-link p,
    .info-box-text, .info-box-number, .card-title,
    table, .btn, h1, h2, h3, h4, h5 {
      font-family: 'Cairo', sans-serif !important;
    }

    /* ── Brand ── */
    .brand-link {
      background: linear-gradient(135deg, #312e81, #4f46e5) !important;
      border-bottom: 1px solid rgba(255,255,255,0.08) !important;
      padding: 14px 16px !important;
      display: flex !important;
      align-items: center !important;
      gap: 10px !important;
      flex-direction: row-reverse !important;
    }
    .brand-logo-wrap {
      width: 36px; height: 36px;
      background: rgba(255,255,255,0.18);
      border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      flex-shrink: 0;
    }
    .brand-logo-wrap i { font-size: 16px; color: #fff; }
    .brand-text {
      font-size: 1.1rem !important; font-weight: 700 !important;
      color: #fff !important; letter-spacing: -0.3px;
      flex: 1; text-align: right;
    }

    /* ── Sidebar ── */
    .main-sidebar {
      background: #1e1b4b !important;
      right: 0 !important;
      left: auto !important;
    }
    .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link.active,
    .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link:hover {
      background: linear-gradient(90deg, #7c3aed, #4f46e5) !important;
      border-radius: 8px !important;
      color: #fff !important;
    }
    .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link {
      color: rgba(255,255,255,0.75) !important;
    }
    .nav-sidebar .nav-link {
      display: flex !important;
      flex-direction: row-reverse !important;
      align-items: center !important;
      border-radius: 8px !important;
      margin: 2px 8px !important;
      padding: 8px 12px !important;
      overflow: hidden !important;
      width: calc(100% - 16px) !important;
    }
    .nav-sidebar .nav-link p {
      flex: 1 !important;
      white-space: nowrap !important;
      overflow: hidden !important;
      text-overflow: ellipsis !important;
      text-align: right !important;
      margin: 0 !important;
      font-size: 0.88rem !important;
    }
    .nav-sidebar .nav-icon {
      flex-shrink: 0 !important;
      width: 1.4rem !important;
      font-size: 0.95rem !important;
      margin-right: 0 !important;
      margin-left: 10px !important;
      text-align: center !important;
    }

    /* user panel */
    .user-panel {
      border-bottom: 1px solid rgba(255,255,255,0.1) !important;
      flex-direction: row-reverse !important;
    }
    .user-panel .info {
      text-align: right !important;
      padding-right: 10px !important;
      padding-left: 0 !important;
    }
    .user-panel .info a { color: #c7d2fe !important; font-weight: 600; }
    .user-panel .info .text-muted { color: #818cf8 !important; font-size: 0.75rem; }

    /* nav-header */
    .nav-header {
      text-align: right !important;
      color: rgba(199,210,254,0.5) !important;
      font-size: 0.7rem !important;
      font-weight: 700 !important;
      padding: 10px 16px 4px !important;
      letter-spacing: 0.5px !important;
    }

    /* ── Navbar ── */
    .main-header.navbar {
      background: #fff !important;
      border-bottom: 1px solid #e5e7eb !important;
      box-shadow: 0 1px 8px rgba(0,0,0,0.06) !important;
      right: 250px !important;
      left: 0 !important;
      margin-right: 0 !important;
    }
    .sidebar-collapse .main-header.navbar {
      right: 4.6rem !important;
    }
    .main-header.navbar .nav-link {
      color: #374151 !important;
      font-weight: 600;
      font-size: 0.875rem;
    }
    .main-header.navbar .nav-link:hover { color: #4f46e5 !important; }
    .navbar-nav.ml-auto { margin-left: 0 !important; margin-right: auto !important; }

    /* ── Content wrapper ── */
    .content-wrapper,
    .main-footer {
      margin-right: 250px !important;
      margin-left: 0 !important;
      background: #f8faff !important;
    }
    .sidebar-collapse .content-wrapper,
    .sidebar-collapse .main-footer {
      margin-right: 4.6rem !important;
    }
    .dark-mode .content-wrapper { background: #0f172a !important; }

    /* ── منع الـ horizontal scroll ── */
    body, .wrapper, .content-wrapper {
      overflow-x: hidden !important;
      max-width: 100vw !important;
    }

    /* ── Info boxes ── */
    .info-box {
      border-radius: 14px !important;
      border: none !important;
      box-shadow: 0 2px 12px rgba(0,0,0,0.07) !important;
      overflow: hidden !important;
      min-height: 90px !important;
    }
    .info-box-icon {
      width: 80px !important;
      font-size: 1.6rem !important;
      border-radius: 0 !important;
      flex-shrink: 0 !important;
    }
    .info-box-icon i { color: #fff !important; }
    .info-box-content {
      overflow: hidden !important;
      text-overflow: ellipsis !important;
      text-align: right !important;
    }
    .info-box-text {
      font-size: 0.82rem !important;
      font-weight: 600 !important;
      color: #6b7280 !important;
      text-transform: none !important;
    }
    .info-box-number {
      font-size: 1.8rem !important;
      font-weight: 700 !important;
      color: #111827 !important;
    }
    .dark-mode .info-box-number { color: #f9fafb !important; }
    .dark-mode .info-box-text  { color: #d1d5db !important; }

    .ib-indigo .info-box-icon { background: linear-gradient(135deg, #6366f1, #4f46e5); }
    .ib-teal   .info-box-icon { background: linear-gradient(135deg, #14b8a6, #0d9488); }
    .ib-green  .info-box-icon { background: linear-gradient(135deg, #22c55e, #16a34a); }
    .ib-blue   .info-box-icon { background: linear-gradient(135deg, #3b82f6, #2563eb); }
    .ib-rose   .info-box-icon { background: linear-gradient(135deg, #f43f5e, #e11d48); }
    .ib-amber  .info-box-icon { background: linear-gradient(135deg, #f59e0b, #d97706); }
    .ib-purple .info-box-icon { background: linear-gradient(135deg, #a855f7, #9333ea); }
    .ib-cyan   .info-box-icon { background: linear-gradient(135deg, #06b6d4, #0891b2); }

    /* ── Cards ── */
    .card {
      border-radius: 14px !important;
      border: none !important;
      box-shadow: 0 2px 12px rgba(0,0,0,0.07) !important;
    }
    .card-header {
      border-radius: 14px 14px 0 0 !important;
      font-weight: 700;
      font-size: 0.95rem;
      padding: 14px 18px !important;
    }
    .card.card-primary > .card-header {
      background: linear-gradient(90deg, #4f46e5, #7c3aed) !important;
      border-bottom: none;
    }
    .card-tools {
      margin-left: 0 !important;
      margin-right: auto !important;
    }
    .dark-mode .card { background: #1f2937 !important; }
    .dark-mode .card-header { background: #111827 !important; }

    /* ── Tables ── */
    .table thead th {
      background: #f3f4f6;
      color: #374151;
      font-size: 0.82rem;
      font-weight: 700;
      border-bottom: 2px solid #e5e7eb !important;
      text-align: right !important;
    }
    .table td {
      font-size: 0.875rem;
      color: #374151;
      vertical-align: middle !important;
      text-align: right !important;
    }
    .dark-mode .table thead th { background: #111827; color: #d1d5db; }
    .dark-mode .table td { color: #d1d5db; }
    .table a { color: #4f46e5 !important; font-weight: 600; text-decoration: none; }
    .table a:hover { color: #7c3aed !important; text-decoration: underline; }

    /* ── Content header ── */
    .content-header h1 { font-size: 1.4rem !important; font-weight: 700 !important; }
    .content-header .breadcrumb { background: transparent; }
    .breadcrumb-item + .breadcrumb-item::before {
      float: right !important;
      padding-right: 0 !important;
      padding-left: 0.5rem !important;
    }
  </style>
</head>

<body class="hold-transition dark-mode sidebar-mini layout-fixed">
<div class="wrapper">

  <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__wobble" src="{{ asset('admin/dist/img/AdminLTELogo.png') }}"
         alt="AdminLTELogo" height="60" width="60">
  </div>

  @include('admin.layouts.nav-top')
  @include('admin.layouts.side-nav')

  <div class="content-wrapper">
    @yield('content')
  </div>

  <aside class="control-sidebar control-sidebar-dark"></aside>

</div>

<script src="{{ asset('admin/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('admin/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('admin/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
<script src="{{ asset('admin/dist/js/adminlte.js') }}"></script>
<script src="{{ asset('admin/plugins/chart.js/Chart.min.js') }}"></script>
<script src="{{ asset('admin/dist/js/demo.js') }}"></script>

<script>
$(document).ready(function () {
    $('[data-widget="pushmenu"]').on('click', function () {
        setTimeout(function() {
            if ($('body').hasClass('sidebar-collapse')) {
                $('.content-wrapper, .main-header.navbar').css('margin-right', '4.6rem');
                $('.main-header.navbar').css('right', '4.6rem');
            } else {
                $('.content-wrapper, .main-header.navbar').css('margin-right', '250px');
                $('.main-header.navbar').css('right', '250px');
            }
        }, 50);
    });
});
</script>

</body>
</html>