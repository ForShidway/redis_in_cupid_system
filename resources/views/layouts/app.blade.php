<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Cupid System') — Cupid Analytics</title>
    <meta name="description" content="Cupid Relationship Analytics & Prediction System — Analisis kompatibilitas pasangan berbasis Machine Learning">

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts CDN -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary:   #e84393;
            --primary-d: #c1206f;
            --secondary: #6c3aff;
            --dark:      #0f0f1a;
            --card-bg:   #1a1a2e;
            --sidebar-bg:#12122a;
            --surface:   #1e1e35;
            --border:    rgba(255,255,255,0.08);
            --text:      #e8e8f0;
            --muted:     #8888aa;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--dark);
            color: var(--text);
            margin: 0;
            min-height: 100vh;
        }

        /* ── Sidebar ── */
        #sidebar {
            width: 260px;
            min-height: 100vh;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--border);
            position: fixed;
            top: 0; left: 0;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .sidebar-brand {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid var(--border);
        }
        .sidebar-brand .logo-heart { font-size: 1.8rem; }
        .sidebar-brand h5 {
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--primary);
            margin: 0;
        }
        .sidebar-brand small { color: var(--muted); font-size: 0.72rem; }

        .sidebar-nav { flex: 1; padding: 1rem 0; }

        .nav-section-title {
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: var(--muted);
            padding: 0.75rem 1.25rem 0.25rem;
        }

        .sidebar-nav .nav-link {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.6rem 1.25rem;
            color: var(--muted);
            border-radius: 0;
            font-size: 0.88rem;
            font-weight: 500;
            transition: all 0.2s;
            border-left: 3px solid transparent;
            text-decoration: none;
        }
        .sidebar-nav .nav-link:hover {
            color: var(--text);
            background: rgba(232,67,147,0.08);
        }
        .sidebar-nav .nav-link.active {
            color: var(--primary);
            background: rgba(232,67,147,0.12);
            border-left-color: var(--primary);
        }
        .sidebar-nav .nav-link i { font-size: 1rem; }

        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid var(--border);
            font-size: 0.78rem;
            color: var(--muted);
        }

        /* ── Main Content ── */
        #main { margin-left: 260px; min-height: 100vh; }

        .topbar {
            background: var(--card-bg);
            border-bottom: 1px solid var(--border);
            padding: 0.85rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
        }
        .topbar h4 {
            font-size: 1rem;
            font-weight: 600;
            margin: 0;
            color: var(--text);
        }
        .topbar .user-badge {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 50px;
            padding: 0.35rem 0.85rem;
            font-size: 0.82rem;
            color: var(--muted);
        }
        .topbar .user-badge i { color: var(--primary); }

        .content-body { padding: 1.75rem 1.5rem; }

        /* ── Cards ── */
        .card-cupid {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
        }
        .card-cupid .card-header-cupid {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--border);
            font-weight: 600;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--text);
        }

        /* ── Stat Cards ── */
        .stat-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 1.25rem;
            transition: transform 0.2s, box-shadow 0.2s;
            position: relative;
            overflow: hidden;
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
        }
        .stat-card.pink::before  { background: linear-gradient(90deg, #e84393, #ff6b9d); }
        .stat-card.green::before { background: linear-gradient(90deg, #00d4aa, #00f5c8); }
        .stat-card.red::before   { background: linear-gradient(90deg, #ff4466, #ff7799); }
        .stat-card.blue::before  { background: linear-gradient(90deg, #6c3aff, #9b6bff); }
        .stat-card.orange::before{ background: linear-gradient(90deg, #ff8c42, #ffba6e); }

        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 30px rgba(0,0,0,0.3); }
        .stat-card .stat-icon {
            width: 44px; height: 44px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
            margin-bottom: 0.75rem;
        }
        .stat-card .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
            line-height: 1;
            margin-bottom: 0.25rem;
        }
        .stat-card .stat-label {
            font-size: 0.78rem;
            color: var(--muted);
            font-weight: 500;
        }

        /* ── Tables ── */
        .table-cupid { color: var(--text); font-size: 0.85rem; }
        .table-cupid thead th {
            background: var(--surface);
            color: var(--muted);
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-color: var(--border);
            padding: 0.65rem 0.75rem;
        }
        .table-cupid tbody tr { border-color: var(--border); transition: background 0.15s; }
        .table-cupid tbody tr:hover { background: rgba(255,255,255,0.04); }
        .table-cupid tbody td { border-color: var(--border); padding: 0.6rem 0.75rem; vertical-align: middle; }

        /* ── Badges ── */
        .badge-compatible   { background: rgba(0,212,170,0.15); color: #00d4aa; border: 1px solid rgba(0,212,170,0.3); }
        .badge-incompatible { background: rgba(255,68,102,0.15); color: #ff4466; border: 1px solid rgba(255,68,102,0.3); }

        /* ── Score bar ── */
        .score-bar { height: 6px; border-radius: 3px; background: var(--surface); overflow: hidden; }
        .score-fill { height: 100%; border-radius: 3px; background: linear-gradient(90deg, #e84393, #6c3aff); }

        /* ── Forms ── */
        .form-control-dark, .form-select-dark {
            background: var(--surface);
            border: 1px solid var(--border);
            color: var(--text);
            border-radius: 8px;
        }
        .form-control-dark:focus, .form-select-dark:focus {
            background: var(--surface);
            border-color: var(--primary);
            color: var(--text);
            box-shadow: 0 0 0 3px rgba(232,67,147,0.15);
        }
        .form-control-dark::placeholder { color: var(--muted); }
        .form-label-dark { color: var(--muted); font-size: 0.8rem; font-weight: 500; margin-bottom: 0.4rem; }

        /* ── Buttons ── */
        .btn-pink {
            background: linear-gradient(135deg, #e84393, #c1206f);
            color: #fff; border: none; border-radius: 8px;
            font-weight: 600; font-size: 0.875rem;
            transition: opacity 0.2s, transform 0.15s;
        }
        .btn-pink:hover { opacity: 0.88; transform: translateY(-1px); color: #fff; }

        .btn-purple {
            background: linear-gradient(135deg, #6c3aff, #9b6bff);
            color: #fff; border: none; border-radius: 8px;
            font-weight: 600; font-size: 0.875rem;
        }
        .btn-purple:hover { opacity: 0.88; color: #fff; }

        /* ── Pagination ── */
        .pagination .page-link {
            background: var(--surface);
            border-color: var(--border);
            color: var(--muted);
        }
        .pagination .page-item.active .page-link {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }
        .pagination .page-link:hover {
            background: rgba(232,67,147,0.15);
            color: var(--primary);
        }

        /* ── Alerts ── */
        .alert-dark-info {
            background: rgba(108,58,255,0.12);
            border: 1px solid rgba(108,58,255,0.3);
            color: #b8a4ff; border-radius: 10px;
        }
        .alert-dark-danger {
            background: rgba(255,68,102,0.12);
            border: 1px solid rgba(255,68,102,0.3);
            color: #ff9aaa; border-radius: 10px;
        }
        .alert-dark-success {
            background: rgba(0,212,170,0.12);
            border: 1px solid rgba(0,212,170,0.3);
            color: #6efcda; border-radius: 10px;
        }

        /* ── Version badge ── */
        .version-badge {
            display: inline-block;
            background: rgba(255,68,102,0.15);
            color: #ff7799;
            border: 1px solid rgba(255,68,102,0.3);
            border-radius: 20px;
            font-size: 0.65rem;
            font-weight: 700;
            padding: 0.1rem 0.5rem;
            letter-spacing: 0.05em;
        }

        @media (max-width: 768px) {
            #sidebar { transform: translateX(-260px); }
            #main { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- ── SIDEBAR ── --}}
<nav id="sidebar">
    <div class="sidebar-brand">
        <div class="d-flex align-items-center gap-2">
            <span class="logo-heart">💘</span>
            <div>
                <h5>Cupid System</h5>
                <small>Relationship Analytics</small>
            </div>
        </div>
    </div>

    <div class="sidebar-nav">
        <div class="nav-section-title">Menu Utama</div>
        <a href="{{ route('dashboard') }}"
           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i> Dashboard
        </a>
        <a href="{{ route('pairs.index') }}"
           class="nav-link {{ request()->routeIs('pairs.index') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Browse Data
        </a>
        <a href="{{ route('pairs.search') }}"
           class="nav-link {{ request()->routeIs('pairs.search') ? 'active' : '' }}">
            <i class="bi bi-search"></i> Search & Filter
        </a>
        <a href="{{ route('analytics') }}"
           class="nav-link {{ request()->routeIs('analytics') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line"></i> Analytics
        </a>

        <div class="nav-section-title mt-2">ML & Performance</div>
        <a href="{{ route('prediction') }}"
           class="nav-link {{ request()->routeIs('prediction') ? 'active' : '' }}">
            <i class="bi bi-cpu"></i> Prediction
        </a>
        <a href="{{ route('benchmark') }}"
           class="nav-link {{ request()->routeIs('benchmark') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Benchmark
        </a>

        <div class="nav-section-title mt-2">Akun</div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link w-100 border-0 cursor-pointer" style="background:none;text-align:left;">
                <i class="bi bi-box-arrow-left"></i> Logout
            </button>
        </form>
    </div>

    <div class="sidebar-footer">
        <span class="version-badge">v1.0 No-Redis</span>
        <div class="mt-1">Direct MySQL Access</div>
    </div>
</nav>

{{-- ── MAIN CONTENT ── --}}
<div id="main">
    <div class="topbar">
        <h4>
            <i class="bi bi-chevron-right me-1" style="color:var(--primary)"></i>
            @yield('title', 'Dashboard')
        </h4>
        <div class="user-badge">
            <i class="bi bi-person-circle"></i>
            {{ Auth::user()->name ?? 'Admin' }}
        </div>
    </div>

    <div class="content-body">
        @if(session('success'))
            <div class="alert alert-dark-success mb-3">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-dark-danger mb-3">
                <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
