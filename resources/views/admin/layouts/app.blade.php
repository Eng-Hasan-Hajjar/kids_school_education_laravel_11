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
    /* ── Arabic font ── */
    body, .navbar, .sidebar, .brand-text, .nav-link p, .info-box-text,
    .info-box-number, .card-title, table, .btn, h1, h2, h3, h4, h5 {
      font-family: 'Cairo', sans-serif !important;
    }

    /* ── Sidebar brand ── */
    .brand-link {
      background: linear-gradient(135deg, #312e81, #4f46e5) !important;
      border-bottom: 1px solid rgba(255,255,255,0.08) !important;
      padding: 14px 16px !important;
      display: flex; align-items: center; gap: 10px;
    }
    .brand-logo-wrap {
      width: 36px; height: 36px; background: rgba(255,255,255,0.18);
      border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .brand-logo-wrap i { font-size: 16px; color: #fff; }
    .brand-text {
      font-size: 1.1rem !important; font-weight: 700 !important;
      color: #fff !important; letter-spacing: -0.3px;
    }

    /* ── Sidebar ── */
    .main-sidebar { background: #1e1b4b !important; border-left: none !important; }
    .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link.active,
    .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link:hover {
      background: linear-gradient(90deg, #4f46e5, #7c3aed) !important;
      border-radius: 8px !important; color: #fff !important;
    }
    .nav-sidebar .nav-link { border-radius: 8px !important; margin: 2px 8px !important; padding: 8px 12px !important; }
    .nav-sidebar .nav-link p { font-size: 0.88rem !important; }
    .nav-icon { width: 1.4rem !important; font-size: 0.95rem !important; }
    .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link { color: rgba(255,255,255,0.75) !important; }
    .user-panel { border-bottom: 1px solid rgba(255,255,255,0.1) !important; }
    .user-panel .info a { color: #c7d2fe !important; font-weight: 600; }
    .user-panel .info .text-muted { color: #818cf8 !important; font-size: 0.75rem; }

    /* ── Navbar ── */
    .main-header.navbar { background: #fff !important; border-bottom: 1px solid #e5e7eb !important;
      box-shadow: 0 1px 8px rgba(0,0,0,0.06) !important; }
    .main-header.navbar .nav-link { color: #374151 !important; font-weight: 600; font-size: 0.875rem; }
    .main-header.navbar .nav-link:hover { color: #4f46e5 !important; }

    /* ── Info boxes ── */
    .info-box {
      border-radius: 14px !important; border: none !important;
      box-shadow: 0 2px 12px rgba(0,0,0,0.07) !important;
      overflow: hidden; min-height: 90px !important;
    }
    .info-box-icon { width: 80px !important; font-size: 1.6rem !important; border-radius: 0 !important; }
    .info-box-text { font-size: 0.82rem !important; font-weight: 600 !important; color: #6b7280 !important; text-transform: none !important; }
    .info-box-number { font-size: 1.8rem !important; font-weight: 700 !important; color: #111827 !important; }
    .dark-mode .info-box-number { color: #f9fafb !important; }
    .dark-mode .info-box-text  { color: #d1d5db !important; }

    /* Custom info-box colors */
    .ib-indigo .info-box-icon  { background: linear-gradient(135deg, #6366f1, #4f46e5); }
    .ib-teal   .info-box-icon  { background: linear-gradient(135deg, #14b8a6, #0d9488); }
    .ib-green  .info-box-icon  { background: linear-gradient(135deg, #22c55e, #16a34a); }
    .ib-blue   .info-box-icon  { background: linear-gradient(135deg, #3b82f6, #2563eb); }
    .ib-rose   .info-box-icon  { background: linear-gradient(135deg, #f43f5e, #e11d48); }
    .ib-amber  .info-box-icon  { background: linear-gradient(135deg, #f59e0b, #d97706); }
    .ib-purple .info-box-icon  { background: linear-gradient(135deg, #a855f7, #9333ea); }
    .ib-cyan   .info-box-icon  { background: linear-gradient(135deg, #06b6d4, #0891b2); }
    .info-box-icon i { color: #fff !important; }

    /* ── Cards ── */
    .card { border-radius: 14px !important; border: none !important;
      box-shadow: 0 2px 12px rgba(0,0,0,0.07) !important; }
    .card-header { border-radius: 14px 14px 0 0 !important; font-weight: 700; font-size: 0.95rem; padding: 14px 18px !important; }
    .card.card-primary > .card-header { background: linear-gradient(90deg, #4f46e5, #7c3aed) !important; border-bottom: none; }
    .dark-mode .card { background: #1f2937 !important; }
    .dark-mode .card-header { background: #111827 !important; }

    /* ── Tables ── */
    .table thead th { background: #f3f4f6; color: #374151; font-size: 0.82rem;
      font-weight: 700; border-bottom: 2px solid #e5e7eb !important; }
    .dark-mode .table thead th { background: #111827; color: #d1d5db; }
    .table td { font-size: 0.875rem; color: #374151; vertical-align: middle !important; }
    .dark-mode .table td { color: #d1d5db; }
    .table a { color: #4f46e5 !important; font-weight: 600; text-decoration: none; }
    .table a:hover { color: #7c3aed !important; text-decoration: underline; }

    /* ── Content wrapper ── */
    .content-wrapper { background: #f8faff !important; }
    .dark-mode .content-wrapper { background: #0f172a !important; }

    /* ── Section heading ── */
    .content-header h1 { font-size: 1.4rem !important; font-weight: 700 !important; }
    .content-header .breadcrumb { background: transparent; }

    /* ── RTL fixes ── */
    .navbar-nav.ml-auto { margin-left: 0 !important; margin-right: auto !important; }
    .right.fas.fa-angle-left { margin-right: auto; margin-left: 0; }




    /* ── RTL Sidebar Fix ─────────────────────────────── */

/* Move sidebar to right */
.main-sidebar {
    right: 0 !important;
    left: auto !important;
}

/* Push content from right (not left) */
.content-wrapper,
.main-header,
.main-footer {
    margin-right: 250px !important;
    margin-left: 0 !important;
}

/* When sidebar is collapsed */
.sidebar-collapse .content-wrapper,
.sidebar-collapse .main-header,
.sidebar-collapse .main-footer {
    margin-right: 4.6rem !important;
    margin-left: 0 !important;
}

/* Sidebar mini mode */
.sidebar-mini.sidebar-collapse .main-sidebar:hover ~ .content-wrapper {
    margin-right: 250px !important;
}

/* Fix the push menu animation direction */
body.sidebar-open .content-wrapper {
    transform: translate(250px, 0) !important;
}

/* ── No horizontal scroll ────────────────────────── */
body,
.wrapper,
.content-wrapper {
    overflow-x: hidden !important;
    max-width: 100vw !important;
}

/* ── Navbar RTL fixes ────────────────────────────── */
.main-header.navbar {
    right: 250px !important;
    left: 0 !important;
    margin-right: 0 !important;
}
.sidebar-collapse .main-header.navbar {
    right: 4.6rem !important;
}

/* Push menu icon direction */
[data-widget="pushmenu"] {
    float: right !important;
}

/* ── Treeview arrow fix ──────────────────────────── */
.nav-sidebar .nav-treeview {
    padding-right: 1rem !important;
    padding-left: 0 !important;
}
.nav-sidebar > .nav-item > .nav-link > .right {
    left: 1rem !important;
    right: auto !important;
}

/* ── Breadcrumb RTL ──────────────────────────────── */
.breadcrumb-item + .breadcrumb-item::before {
    float: right !important;
    padding-right: 0 !important;
    padding-left: 0.5rem !important;
    content: "\\" !important;
}

/* ── Info boxes no overflow ──────────────────────── */
.info-box {
    overflow: hidden !important;
}
.info-box-content {
    overflow: hidden !important;
    text-overflow: ellipsis !important;
}

/* ── Fix card tools button direction ─────────────── */
.card-tools {
    margin-left: 0 !important;
    margin-right: auto !important;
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
    // Fix pushmenu for RTL
    $('[data-widget="pushmenu"]').on('click', function () {
        if ($('body').hasClass('sidebar-collapse')) {
            $('.content-wrapper, .main-header').css('margin-right', '250px');
        } else {
            $('.content-wrapper, .main-header').css('margin-right', '4.6rem');
        }
    });
});
</script>


</body>
</html>