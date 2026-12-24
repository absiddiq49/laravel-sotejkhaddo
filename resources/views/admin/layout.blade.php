<!doctype html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'অ্যাডমিন প্যানেল') — সতেজ খাদ্য</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #F6FAF4;
            --card: #FFFFFF;
            --ink: #1A2B16;
            --ink-soft: #485844;
            --muted: #71806D;
            --border: #E2EBDD;
            --border-strong: #CBD9C4;
            --green: #2F9E12;
            --green-dark: #22780B;
            --saffron: #FF7A00;
            --gold: #FF8C00;
            --whatsapp: #16A34A;
            --danger: #B91C1C;
            --radius: 12px;
            --shadow-sm: 0 1px 2px rgba(26, 43, 22, 0.04), 0 4px 14px rgba(26, 43, 22, 0.03);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Noto Sans Bengali', 'Geist', system-ui, sans-serif;
            background: var(--bg);
            color: var(--ink);
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font-family: inherit; }

        /* Shell Layout */
        .admin-shell {
            display: grid;
            grid-template-columns: 248px minmax(0, 1fr);
            min-height: 100vh;
        }

        /* Sticky Full-Height Sidebar */
        .admin-side {
            position: sticky;
            top: 0;
            height: 100vh;
            background: linear-gradient(180deg, #1E5410 0%, #143A0A 100%);
            color: #fff;
            padding: 20px 14px 16px;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255, 255, 255, 0.06);
            overflow-y: auto;
        }

        .admin-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 4px 10px 18px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 18px;
        }
        .admin-brand-mark {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: rgba(255, 255, 255, 0.12);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .admin-brand-text { line-height: 1.15; }
        .admin-brand-name { font-family: 'Noto Serif Bengali', serif; font-size: 17px; font-weight: 700; display: block; }
        .admin-brand-sub { font-family: 'Geist', sans-serif; font-size: 10.5px; letter-spacing: 0.08em; text-transform: uppercase; color: rgba(255, 255, 255, 0.6); }

        .side-section-label {
            font-size: 10.5px;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.45);
            padding: 0 12px 6px;
            font-weight: 600;
        }
        .side-nav { display: flex; flex-direction: column; gap: 4px; margin-bottom: 18px; }
        .admin-nav-link {
            position: relative;
            height: 40px;
            padding: 0 12px;
            border-radius: 9px;
            font-size: 13.5px;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.8);
            display: flex;
            align-items: center;
            gap: 10px;
            transition: background 0.15s ease, color 0.15s ease;
            border: none;
            background: transparent;
            cursor: pointer;
            width: 100%;
            text-align: left;
            white-space: nowrap;
        }
        .admin-nav-link svg { width: 17px; height: 17px; flex-shrink: 0; opacity: 0.85; }
        .admin-nav-link:hover { background: rgba(255, 255, 255, 0.08); color: #fff; }
        .admin-nav-link.active {
            background: rgba(255, 255, 255, 0.13);
            color: #fff;
            font-weight: 600;
        }
        .admin-nav-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 8px;
            bottom: 8px;
            width: 3px;
            border-radius: 0 3px 3px 0;
            background: var(--saffron);
        }

        .side-footer {
            margin-top: auto;
            padding-top: 14px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .admin-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 10px;
            border-radius: 9px;
            background: rgba(255, 255, 255, 0.06);
            margin-bottom: 4px;
        }
        .admin-avatar {
            width: 30px;
            height: 30px;
            border-radius: 999px;
            background: var(--saffron);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-family: 'Geist', sans-serif;
            font-size: 12px;
            font-weight: 700;
            flex-shrink: 0;
        }
        .admin-profile-meta { min-width: 0; line-height: 1.2; }
        .admin-profile-name { font-size: 12.5px; font-weight: 600; color: #fff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .admin-profile-email { font-family: 'Geist', sans-serif; font-size: 10.5px; color: rgba(255, 255, 255, 0.58); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        /* Main Area */
        .admin-content-col { display: flex; flex-direction: column; min-width: 0; }
        .admin-topbar {
            position: sticky;
            top: 0;
            z-index: 20;
            height: 60px;
            background: rgba(245, 243, 239, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border);
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .topbar-crumb { display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--muted); }
        .topbar-crumb strong { color: var(--ink); font-weight: 600; }
        .topbar-date { font-size: 12.5px; color: var(--muted); white-space: nowrap; }

        .admin-main { padding: 24px 28px 40px; max-width: 1320px; width: 100%; margin: 0 auto; }

        .page-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 22px;
        }
        .admin-title { font-family: 'Noto Sans Bengali', sans-serif; font-size: 26px; font-weight: 700; line-height: 1.2; color: var(--ink); }
        .admin-subtitle { font-size: 13px; color: var(--muted); margin-top: 3px; }
        .head-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }

        /* Cards */
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px;
            box-shadow: var(--shadow-sm);
        }
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding-bottom: 14px;
            margin-bottom: 14px;
            border-bottom: 1px solid var(--border);
        }
        .card-title { font-size: 15.5px; font-weight: 700; color: var(--ink); }

        /* Equal 4-Column KPI Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }
        .stat-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 18px 20px;
            box-shadow: var(--shadow-sm);
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .stat-top { display: flex; justify-content: space-between; align-items: center; gap: 8px; }
        .stat-label { font-size: 12.5px; font-weight: 500; color: var(--muted); white-space: nowrap; }
        .stat-icon {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .stat-icon svg { width: 17px; height: 17px; }
        .stat-value { font-size: 26px; font-weight: 800; line-height: 1.1; color: var(--ink); font-variant-numeric: tabular-nums; }
        .stat-foot { font-size: 11.5px; color: var(--muted); }

        /* Unified Buttons */
        .btn {
            height: 36px;
            padding: 0 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            cursor: pointer;
            border: 1px solid transparent;
            white-space: nowrap;
            vertical-align: middle;
            line-height: 1;
            transition: all 0.15s ease;
        }
        .btn svg { width: 15px; height: 15px; flex-shrink: 0; }
        .btn-sm { height: 32px; padding: 0 11px; font-size: 12.5px; }
        .btn-icon { width: 32px; height: 32px; padding: 0; }
        .btn-green { background: var(--green); color: #fff; }
        .btn-green:hover { background: var(--green-dark); }
        .btn-whatsapp { background: var(--whatsapp); color: #fff; }
        .btn-whatsapp:hover { background: #15803D; }
        .btn-gold { background: var(--gold); color: var(--ink); }
        .btn-gold:hover { background: #E39B10; }
        .btn-light { background: #fff; border-color: var(--border-strong); color: var(--ink); }
        .btn-light:hover { background: #FAF7F2; border-color: #C4B7A8; }
        .btn-danger { background: #FEF2F2; border-color: #FECACA; color: var(--danger); }
        .btn-danger:hover { background: #FEE2E2; }

        /* Form Inputs (consistent 40px height) */
        .input, .select {
            height: 40px;
            padding: 0 12px;
            border: 1px solid var(--border-strong);
            border-radius: 8px;
            font-size: 13.5px;
            color: var(--ink);
            background: #fff;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .input:focus, .select:focus, .textarea:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(14, 77, 43, 0.1);
        }
        .textarea {
            padding: 10px 12px;
            border: 1px solid var(--border-strong);
            border-radius: 8px;
            font-size: 13.5px;
            color: var(--ink);
            background: #fff;
            outline: none;
            resize: vertical;
        }
        .select-sm { height: 32px; padding: 0 8px; font-size: 12.5px; border-radius: 7px; }

        /* Tables */
        .table-wrap { overflow-x: auto; margin: 0 -20px; padding: 0 20px; }
        table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
        th {
            text-align: left;
            padding: 11px 12px;
            font-size: 12px;
            font-weight: 600;
            color: var(--muted);
            background: #FAF8F5;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }
        td {
            padding: 13px 12px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: #FCFAF7; }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }
        .badge-dot { width: 6px; height: 6px; border-radius: 999px; display: inline-block; }
        .badge-pending { background: #FEF3C7; color: #92400E; }
        .badge-pending .badge-dot { background: #D97706; }
        .badge-confirmed { background: #E0F2FE; color: #075985; }
        .badge-confirmed .badge-dot { background: #0284C7; }
        .badge-shipped { background: #EDE9FE; color: #5B21B6; }
        .badge-shipped .badge-dot { background: #7C3AED; }
        .badge-delivered { background: #DCFCE7; color: #166534; }
        .badge-delivered .badge-dot { background: #16A34A; }
        .badge-cancelled { background: #FEE2E2; color: #991B1B; }
        .badge-cancelled .badge-dot { background: #DC2626; }

        /* Filter Pills */
        .status-pills { display: flex; flex-wrap: wrap; gap: 6px; }
        .status-pill {
            height: 32px;
            padding: 0 12px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 500;
            color: var(--ink-soft);
            background: #fff;
            border: 1px solid var(--border);
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }
        .status-pill:hover { border-color: var(--border-strong); color: var(--ink); }
        .status-pill.active { background: var(--ink); color: #fff; border-color: var(--ink); }
        .pill-count {
            font-size: 11px;
            padding: 1px 6px;
            border-radius: 999px;
            background: rgba(0, 0, 0, 0.06);
        }
        .status-pill.active .pill-count { background: rgba(255, 255, 255, 0.2); color: #fff; }

        /* Toggle Switch */
        .switch-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 14px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #FAF8F5;
            cursor: pointer;
        }
        .switch { position: relative; width: 42px; height: 24px; flex-shrink: 0; }
        .switch input { opacity: 0; width: 0; height: 0; }
        .switch-slider {
            position: absolute;
            inset: 0;
            background: #D6CEC4;
            border-radius: 999px;
            transition: 0.2s;
        }
        .switch-slider::before {
            content: '';
            position: absolute;
            width: 18px;
            height: 18px;
            left: 3px;
            bottom: 3px;
            background: #fff;
            border-radius: 50%;
            transition: 0.2s;
            box-shadow: 0 1px 3px rgba(0,0,0,0.2);
        }
        .switch input:checked + .switch-slider { background: var(--green); }
        .switch input:checked + .switch-slider::before { transform: translateX(18px); }

        .alert-success {
            background: #DCFCE7;
            border: 1px solid #BBF7D0;
            color: #166534;
            padding: 11px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 13.5px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .admin-split-main { display: grid; grid-template-columns: 1.5fr 1fr; gap: 20px; align-items: start; }
        .admin-split-side { display: grid; grid-template-columns: 1fr 1.5fr; gap: 20px; align-items: start; }
        .admin-form-row-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
        .admin-form-row-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }

        /* Responsive */
        @media (max-width: 1100px) {
            .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .admin-split-main, .admin-split-side { grid-template-columns: 1fr; }
        }
        @media (max-width: 820px) {
            .admin-shell { grid-template-columns: 1fr; }
            .admin-side { position: static; height: auto; flex-direction: row; flex-wrap: wrap; align-items: center; gap: 6px; padding: 12px; }
            .admin-brand { border: none; margin: 0; padding: 0 8px 0 0; }
            .side-section-label, .admin-profile { display: none; }
            .side-nav { flex-direction: row; flex-wrap: wrap; margin: 0; }
            .side-footer { flex-direction: row; border: none; padding: 0; margin: 0 0 0 auto; }
            .admin-nav-link { height: 34px; font-size: 12.5px; padding: 0 10px; }
            .admin-topbar { padding: 0 16px; }
            .admin-main { padding: 16px; }
            .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
        }
        @media (max-width: 520px) {
            .stats-grid, .admin-form-row-3, .admin-form-row-2 { grid-template-columns: 1fr; }
            .admin-title { font-size: 22px; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="admin-shell">
        <aside class="admin-side">
            <a href="{{ route('admin.dashboard') }}" class="admin-brand" style="border-bottom:1px solid rgba(255,255,255,0.12);padding:6px 8px 16px;margin-bottom:16px;justify-content:center;">
                <img src="{{ asset('images/sotejkhaddo-logo.png') }}?v={{ filemtime(public_path('images/sotejkhaddo-logo.png')) }}" alt="Sotej Khaddo" style="height:38px;width:auto;object-fit:contain;filter:brightness(1.12);">
            </a>

            <div class="side-section-label">মেনু</div>
            <nav class="side-nav">
                <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
                    <span>ড্যাশবোর্ড</span>
                </a>
                <a href="{{ route('admin.orders') }}" class="admin-nav-link {{ request()->routeIs('admin.orders*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                    <span>অর্ডারসমূহ</span>
                </a>
                <a href="{{ route('admin.products') }}" class="admin-nav-link {{ request()->routeIs('admin.products*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
                    <span>পণ্যসমূহ</span>
                </a>
                <a href="{{ route('admin.banners') }}" class="admin-nav-link {{ request()->routeIs('admin.banners*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="14" x="3" y="5" rx="2"/><circle cx="9" cy="10" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                    <span>ব্যানার স্লাইড</span>
                </a>
                <a href="{{ route('admin.orders.export') }}" class="admin-nav-link">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
                    <span>CSV এক্সপোর্ট</span>
                </a>
            </nav>

            <div class="side-footer">
                <div class="admin-profile">
                    <span class="admin-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
                    <div class="admin-profile-meta">
                        <div class="admin-profile-name">{{ auth()->user()->name ?? 'Admin' }}</div>
                        <div class="admin-profile-email">{{ auth()->user()->email ?? 'admin@sotejkhaddo.com' }}</div>
                    </div>
                </div>
                <a href="{{ route('home') }}" target="_blank" class="admin-nav-link">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h6v6"/><path d="M10 14 21 3"/><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/></svg>
                    <span>সাইট দেখুন</span>
                </a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="admin-nav-link">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                        <span>লগআউট</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="admin-content-col">
            <header class="admin-topbar">
                <div class="topbar-crumb">
                    <span>সতেজ খাদ্য</span>
                    <span>/</span>
                    <strong>@yield('title', 'ড্যাশবোর্ড')</strong>
                </div>
                <div class="topbar-date">{{ now()->setTimezone('Asia/Dhaka')->format('d M Y') }}</div>
            </header>

            <main class="admin-main">
                @if(session('success'))
                    <div class="alert-success">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
