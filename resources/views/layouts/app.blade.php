<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'HR Lex') | HR Lex</title>

    {{-- Bootstrap 5 --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    {{-- Select2 --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css">

    <style>
        :root {
            --cream:       #F6F0D7;
            --sage-light:  #C5D89D;
            --sage:        #9CAB84;
            --sage-dark:   #89986D;
            --sage-darker: #556044;
            --sidebar-width: 260px;
        }

        /* ── BASE ─────────────────────────────────── */
        * { box-sizing: border-box; }

        body {
            background-color: #f2f4f1;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: .9rem;
            color: #2e2e2e;
        }

        /* ── SCROLLBAR ────────────────────────────── */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--sage); border-radius: 4px; }

        /* ══════════════════════════════════════════
           SIDEBAR
        ══════════════════════════════════════════ */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background-color: var(--sage-darker);
            display: flex;
            flex-direction: column;
            z-index: 1040;
            overflow-y: auto;
            transition: transform .3s ease;
        }

        /* Brand */
        .sidebar-brand {
            padding: 22px 20px 16px;
            border-bottom: 1px solid rgba(255,255,255,.12);
            text-decoration: none;
            display: block;
        }

        .sidebar-brand .brand-icon {
            font-size: 1.7rem;
            line-height: 1;
        }

        .sidebar-brand .brand-name {
            font-size: 1.25rem;
            font-weight: 700;
            color: #fff;
            letter-spacing: .5px;
            line-height: 1.1;
            margin-top: 2px;
        }

        .sidebar-brand .brand-sub {
            font-size: .65rem;
            color: rgba(255,255,255,.45);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-top: 2px;
        }

        /* Nav */
        .sidebar-nav { padding: 10px 0; flex: 1; }

        .nav-section-label {
            font-size: .62rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.8px;
            color: rgba(255,255,255,.38);
            padding: 18px 20px 5px;
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,.78);
            padding: 9px 20px;
            font-size: .84rem;
            display: flex;
            align-items: center;
            gap: 10px;
            border-radius: 0;
            transition: all .18s;
            border-left: 3px solid transparent;
            white-space: nowrap;
        }

        .sidebar .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,.09);
        }

        .sidebar .nav-link.active {
            color: #fff;
            background: rgba(197,216,157,.18);
            border-left-color: var(--sage-light);
            font-weight: 600;
        }

        .sidebar .nav-link i {
            font-size: .95rem;
            width: 18px;
            text-align: center;
            flex-shrink: 0;
        }

        /* Submenu */
        .sidebar .collapse-nav .nav-link {
            padding-left: 48px;
            font-size: .8rem;
            color: rgba(255,255,255,.65);
        }

        .sidebar .collapse-nav .nav-link:hover  { color: #fff; }
        .sidebar .collapse-nav .nav-link.active { color: #fff; border-left-color: var(--sage-light); }

        /* Footer */
        .sidebar-footer {
            padding: 12px 20px;
            border-top: 1px solid rgba(255,255,255,.1);
        }

        /* ══════════════════════════════════════════
           MAIN WRAPPER
        ══════════════════════════════════════════ */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ══════════════════════════════════════════
           TOPBAR
        ══════════════════════════════════════════ */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 1030;
            background: #fff;
            border-bottom: 1px solid #e9ecef;
            padding: 0 28px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 1px 6px rgba(0,0,0,.06);
        }

        .topbar .page-title {
            font-size: .95rem;
            font-weight: 600;
            color: #2e2e2e;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .topbar .page-title::before {
            content: '';
            display: inline-block;
            width: 4px;
            height: 18px;
            background: var(--sage-dark);
            border-radius: 2px;
        }

        .topbar .user-menu .dropdown-toggle {
            color: #2e2e2e;
            font-size: .85rem;
            font-weight: 500;
            text-decoration: none;
        }

        .topbar .user-menu .avatar {
            width: 36px;
            height: 36px;
            background: var(--sage-dark);
            color: #fff;
            font-weight: 700;
            font-size: .8rem;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* ══════════════════════════════════════════
           PAGE CONTENT
        ══════════════════════════════════════════ */
        .page-content {
            padding: 26px 28px;
            flex: 1;
        }

        /* ══════════════════════════════════════════
           CARDS
        ══════════════════════════════════════════ */
        .card {
            border: 1px solid #e5e8e3;
            border-radius: 10px;
            box-shadow: 0 1px 5px rgba(0,0,0,.05);
            background: #fff;
        }

        .card-header {
            background: #fff;
            border-bottom: 1px solid #e9ecef;
            font-weight: 600;
            font-size: .9rem;
            color: #2e2e2e;
            border-radius: 10px 10px 0 0 !important;
            padding: 14px 18px;
        }

        .card-header .card-title-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px; height: 28px;
            background: #eef2eb;
            border-radius: 6px;
            color: var(--sage-dark);
            font-size: .85rem;
            margin-right: 8px;
        }

        /* ══════════════════════════════════════════
           STAT CARDS (dashboard)
        ══════════════════════════════════════════ */
        .stat-card {
            border-radius: 12px;
            padding: 20px 22px;
            color: #fff;
            position: relative;
            overflow: hidden;
            border: none;
            box-shadow: 0 3px 12px rgba(0,0,0,.12);
        }

        .stat-card .stat-icon {
            font-size: 2.6rem;
            opacity: .2;
            position: absolute;
            right: 14px;
            bottom: 10px;
        }

        .stat-card .stat-value {
            font-size: 2rem;
            font-weight: 700;
            line-height: 1;
        }

        .stat-card .stat-label {
            font-size: .78rem;
            opacity: .88;
            margin-top: 5px;
            font-weight: 500;
        }

        /* ══════════════════════════════════════════
           BUTTONS — Uniform Design System
        ══════════════════════════════════════════ */

        /* Base reset for all .btn */
        .btn {
            border-radius: 7px;
            font-weight: 500;
            letter-spacing: .01em;
            transition: background-color .18s, border-color .18s, box-shadow .18s, transform .1s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            white-space: nowrap;
        }
        .btn:active { transform: scale(.97); }

        /* sm size */
        .btn-sm {
            padding: 5px 14px;
            font-size: .82rem;
            border-radius: 7px;
        }

        /* xs size — table action buttons */
        .btn-xs {
            padding: 3px 9px;
            font-size: .75rem;
            line-height: 1.5;
            border-radius: 6px;
            font-weight: 500;
        }

        /* ── Primary (Save / Add / Update) ── */
        .btn-primary {
            background-color: var(--sage-dark);
            border-color: var(--sage-dark);
            color: #fff;
        }
        .btn-primary:hover, .btn-primary:focus {
            background-color: var(--sage-darker);
            border-color: var(--sage-darker);
            color: #fff;
            box-shadow: 0 2px 8px rgba(109,124,86,.35);
        }

        /* ── Outline-Primary (View / Edit links) ── */
        .btn-outline-primary {
            color: var(--sage-dark);
            border-color: var(--sage-dark);
        }
        .btn-outline-primary:hover {
            background-color: var(--sage-dark);
            border-color: var(--sage-dark);
            color: #fff;
        }

        /* ── Success (Excel export) ── */
        .btn-success {
            background-color: #3a8a50;
            border-color: #3a8a50;
        }
        .btn-success:hover, .btn-success:focus {
            background-color: #2f7042;
            border-color: #2f7042;
            box-shadow: 0 2px 8px rgba(58,138,80,.3);
        }
        .btn-outline-success {
            color: #3a8a50;
            border-color: #3a8a50;
        }
        .btn-outline-success:hover {
            background-color: #3a8a50;
            border-color: #3a8a50;
            color: #fff;
        }

        /* ── Danger (PDF / Delete) ── */
        .btn-danger {
            background-color: #d03030;
            border-color: #d03030;
        }
        .btn-danger:hover, .btn-danger:focus {
            background-color: #b02626;
            border-color: #b02626;
            box-shadow: 0 2px 8px rgba(208,48,48,.3);
        }
        .btn-outline-danger {
            color: #d03030;
            border-color: #d03030;
        }
        .btn-outline-danger:hover {
            background-color: #d03030;
            border-color: #d03030;
            color: #fff;
        }

        /* ── Secondary / Light (Cancel / Back) ── */
        .btn-light {
            background-color: #f4f5f3;
            border-color: #dde0da;
            color: #555;
        }
        .btn-light:hover {
            background-color: #e8ebe5;
            border-color: #cdd0ca;
            color: #333;
        }
        .btn-outline-secondary {
            color: #6c757d;
            border-color: #ced4da;
        }
        .btn-outline-secondary:hover {
            background-color: #6c757d;
            border-color: #6c757d;
            color: #fff;
        }

        /* ── Info (View) ── */
        .btn-outline-info {
            color: #0891b2;
            border-color: #0891b2;
        }
        .btn-outline-info:hover {
            background-color: #0891b2;
            border-color: #0891b2;
            color: #fff;
        }

        /* ══════════════════════════════════════════
           FORM CONTROLS
        ══════════════════════════════════════════ */
        .form-control:focus,
        .form-select:focus {
            border-color: var(--sage);
            box-shadow: 0 0 0 .2rem rgba(156,171,132,.25);
        }

        /* ══════════════════════════════════════════
           TABLE
        ══════════════════════════════════════════ */
        .table-responsive { border-radius: 0 0 10px 10px; }

        .table thead th {
            background-color: #f8f9fa;
            font-size: .75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .6px;
            color: #6a6a6a;
            border-bottom: 2px solid #e9ecef;
            white-space: nowrap;
            padding: 11px 14px;
        }

        .table tbody td {
            font-size: .855rem;
            vertical-align: middle;
            border-color: #f0f0f0;
            padding: 10px 14px;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(197,216,157,.12);
        }

        /* ══════════════════════════════════════════
           BADGES
        ══════════════════════════════════════════ */
        .badge-status {
            font-size: .72rem;
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: 500;
        }

        /* ══════════════════════════════════════════
           PAGINATION
        ══════════════════════════════════════════ */
        .pagination .page-link {
            color: var(--sage-dark);
            border-color: #dee2e6;
            font-size: .82rem;
        }

        .pagination .page-item.active .page-link {
            background-color: var(--sage-dark);
            border-color: var(--sage-dark);
            color: #fff;
        }

        .pagination .page-link:hover {
            background-color: #eef2eb;
            border-color: var(--sage);
            color: var(--sage-darker);
        }

        /* ══════════════════════════════════════════
           FILTER BAR
        ══════════════════════════════════════════ */
        .filter-bar {
            background: #fff;
            border: 1px solid #e5e8e3;
            border-radius: 8px;
            padding: 14px 18px;
            margin-bottom: 16px;
            box-shadow: 0 1px 4px rgba(0,0,0,.04);
        }

        /* ══════════════════════════════════════════
           MODAL
        ══════════════════════════════════════════ */
        .modal-header {
            background-color: var(--sage-dark);
            color: #fff;
            border-radius: 8px 8px 0 0;
            padding: 14px 20px;
        }

        .modal-header .btn-close { filter: invert(1) brightness(2); }

        .modal-title { font-size: .95rem; font-weight: 600; }

        .modal-footer {
            border-top: 1px solid #e9ecef;
            background: #fff;
            border-radius: 0 0 8px 8px;
        }

        /* ══════════════════════════════════════════
           TOAST
        ══════════════════════════════════════════ */
        .toast-container {
            position: fixed;
            top: 72px;
            right: 24px;
            z-index: 9999;
        }

        .toast {
            min-width: 280px;
            border-radius: 8px;
            box-shadow: 0 4px 16px rgba(0,0,0,.15);
        }

        /* ══════════════════════════════════════════
           PAGE HEADER UTILITY
        ══════════════════════════════════════════ */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .page-header h4 {
            font-size: 1.1rem;
            font-weight: 700;
            color: #2e2e2e;
            margin: 0;
        }

        /* ══════════════════════════════════════════
           RESPONSIVE
        ══════════════════════════════════════════ */
        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- ══════ SIDEBAR ══════ --}}
<aside class="sidebar" id="sidebar">
    <a href="{{ route('dashboard') }}" class="sidebar-brand">
        <div class="brand-icon">🌿</div>
        <div class="brand-name">HR Lex</div>
        <div class="brand-sub">HR Management System</div>
    </a>

    <nav class="sidebar-nav">

        <a href="{{ route('dashboard') }}"
           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>

        <div class="nav-section-label">Recruitment</div>

        <a href="{{ route('applicants.index') }}"
           class="nav-link {{ request()->routeIs('applicants.*') ? 'active' : '' }}">
            <i class="bi bi-person-lines-fill"></i> Applicant Tracker
        </a>

        <a href="{{ route('pre-employment.index') }}"
           class="nav-link {{ request()->routeIs('pre-employment.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-check-fill"></i> Pre-Employment
        </a>

        <a href="{{ route('training.index') }}"
           class="nav-link {{ request()->routeIs('training.*') ? 'active' : '' }}">
            <i class="bi bi-journal-bookmark-fill"></i> Training
        </a>

        <a href="{{ route('onboarding.index') }}"
           class="nav-link {{ request()->routeIs('onboarding.*') ? 'active' : '' }}">
            <i class="bi bi-clipboard2-check-fill"></i> Onboarding
        </a>

        <div class="nav-section-label">Human Resources</div>

        <a href="{{ route('employees.index') }}"
           class="nav-link {{ request()->routeIs('employees.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i> Employee Masterlist
        </a>

        <a href="{{ route('probationary.index') }}"
           class="nav-link {{ request()->routeIs('probationary.*') ? 'active' : '' }}">
            <i class="bi bi-clipboard-data-fill"></i> Probationary
        </a>

        <div class="nav-section-label">System</div>

        <a class="nav-link d-flex justify-content-between align-items-center {{ request()->routeIs('masterfile.*') ? 'active' : '' }}"
           data-bs-toggle="collapse" href="#masterfileCollapse" role="button"
           aria-expanded="{{ request()->routeIs('masterfile.*') ? 'true' : 'false' }}">
            <span><i class="bi bi-database-fill"></i> Masterfile</span>
            <i class="bi bi-chevron-down" style="font-size:.7rem;"></i>
        </a>
        <div class="collapse {{ request()->routeIs('masterfile.*') ? 'show' : '' }}" id="masterfileCollapse">
            <div class="collapse-nav">
                <a href="{{ route('masterfile.departments') }}"        class="nav-link {{ request()->routeIs('masterfile.departments') ? 'active' : '' }}">Departments</a>
                <a href="{{ route('masterfile.positions') }}"          class="nav-link {{ request()->routeIs('masterfile.positions') ? 'active' : '' }}">Positions</a>
                <a href="{{ route('masterfile.statuses') }}"           class="nav-link {{ request()->routeIs('masterfile.statuses') ? 'active' : '' }}">Statuses</a>
                <a href="{{ route('masterfile.application-statuses') }}" class="nav-link {{ request()->routeIs('masterfile.application-statuses') ? 'active' : '' }}">Application Statuses</a>
                <a href="{{ route('masterfile.employment-statuses') }}" class="nav-link {{ request()->routeIs('masterfile.employment-statuses') ? 'active' : '' }}">Employment Statuses</a>
                <a href="{{ route('masterfile.onboarding-tasks') }}"   class="nav-link {{ request()->routeIs('masterfile.onboarding-tasks') ? 'active' : '' }}">Onboarding Tasks</a>
                <a href="{{ route('masterfile.onboarding-statuses') }}" class="nav-link {{ request()->routeIs('masterfile.onboarding-statuses') ? 'active' : '' }}">Onboarding Statuses</a>
                <a href="{{ route('masterfile.requirements') }}"       class="nav-link {{ request()->routeIs('masterfile.requirements') ? 'active' : '' }}">Requirements</a>
            </div>
        </div>

        <a href="{{ route('users.index') }}"
           class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <i class="bi bi-person-gear"></i> User Management
        </a>

    </nav>

    <div class="sidebar-footer">
        <small style="font-size:.65rem; color: rgba(255,255,255,.35);">&copy; {{ date('Y') }} HR Lex</small>
    </div>
</aside>

{{-- ══════ MAIN WRAPPER ══════ --}}
<div class="main-wrapper">

    {{-- TOPBAR --}}
    <header class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm d-lg-none p-1" id="sidebarToggle" style="color:#555;">
                <i class="bi bi-list fs-5"></i>
            </button>
            <span class="page-title">@yield('page-title', 'Dashboard')</span>
        </div>

        <div class="user-menu dropdown">
            <a href="#" class="dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                <span class="avatar">{{ strtoupper(substr(auth()->user()->first_name, 0, 1)) }}</span>
                <span class="d-none d-md-inline" style="font-size:.85rem;">{{ auth()->user()->full_name }}</span>
                <i class="bi bi-chevron-down d-none d-md-inline" style="font-size:.7rem; color:#999;"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" style="min-width:200px; font-size:.85rem;">
                <li class="px-3 py-2">
                    <div class="fw-semibold text-dark">{{ auth()->user()->full_name }}</div>
                    <small class="text-muted">{{ auth()->user()->role?->name ?? 'User' }}</small>
                </li>
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                        <i class="bi bi-key me-2 text-muted"></i>Change Password
                    </a>
                </li>
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </header>

    {{-- PAGE CONTENT --}}
    <main class="page-content">
        @yield('content')
    </main>
</div>

{{-- ══════ CHANGE PASSWORD MODAL ══════ --}}
<div class="modal fade" id="changePasswordModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h6 class="modal-title"><i class="bi bi-key me-2"></i>Change Password</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="changePasswordForm">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.82rem;">Current Password</label>
                        <input type="password" name="current_password" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.82rem;">New Password</label>
                        <input type="password" name="password" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold" style="font-size:.82rem;">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control form-control-sm" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary">Update Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ══════ TOAST ══════ --}}
<div class="toast-container">
    <div id="appToast" class="toast align-items-center border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body fw-semibold" id="toastMessage" style="font-size:.85rem;"></div>
            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

{{-- Sidebar backdrop (mobile) --}}
<div class="offcanvas-backdrop fade" id="sidebarBackdrop" style="display:none;"></div>

{{-- Scripts --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    // CSRF for AJAX
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    // Toast helper
    function showToast(message, type = 'success') {
        const toast  = $('#appToast');
        const colors = { success: 'bg-success', danger: 'bg-danger', warning: 'bg-warning' };
        toast.removeClass('bg-success bg-danger bg-warning text-white')
             .addClass((colors[type] || 'bg-success') + ' text-white');
        $('#toastMessage').text(message);
        new bootstrap.Toast(toast[0], { delay: 3500 }).show();
    }

    // Sidebar mobile toggle
    $('#sidebarToggle').on('click', function () {
        $('#sidebar').toggleClass('show');
        $('#sidebarBackdrop').toggle();
    });
    $('#sidebarBackdrop').on('click', function () {
        $('#sidebar').removeClass('show');
        $(this).hide();
    });

    // Select2 global init
    $(document).ready(function () {
        $('.select2').select2({ theme: 'bootstrap-5', width: '100%' });
    });

    // Change Password AJAX
    $('#changePasswordForm').on('submit', function (e) {
        e.preventDefault();
        $.ajax({
            url: '{{ route("users.change-password") }}',
            method: 'POST',
            data: $(this).serialize(),
            success: function (res) {
                if (res.success) {
                    bootstrap.Modal.getInstance(document.getElementById('changePasswordModal')).hide();
                    showToast(res.message);
                    $('#changePasswordForm')[0].reset();
                } else {
                    showToast(res.message, 'danger');
                }
            },
            error: function (xhr) {
                const errors = xhr.responseJSON?.errors;
                showToast(errors ? Object.values(errors).flat().join(' ') : 'An error occurred.', 'danger');
            }
        });
    });
</script>

@stack('scripts')
</body>
</html>
