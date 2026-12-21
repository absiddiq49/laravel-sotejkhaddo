<!doctype html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'অ্যাডমিন প্যানেল') — সতেজ খাদ্য</title>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700&family=Noto+Serif+Bengali:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #F6F3EE;
            --card: #FFFFFF;
            --ink: #2C180B;
            --muted: #78665A;
            --border: #E5DCD2;
            --green: #0E4D2B;
            --gold: #EFA91E;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Noto Sans Bengali', 'Geist', sans-serif; background: var(--bg); color: var(--ink); line-height: 1.5; }
        a { color: inherit; text-decoration: none; }
        .admin-shell { display: grid; grid-template-columns: 230px 1fr; min-height: 100vh; }
        .admin-side { background: #143A24; color: #fff; padding: 22px 16px; display: flex; flex-direction: column; gap: 6px; }
        .admin-brand { font-size: 19px; font-weight: 700; padding: 4px 10px 18px; border-bottom: 1px solid rgba(255,255,255,0.12); margin-bottom: 10px; }
        .admin-nav-link { padding: 10px 12px; border-radius: 8px; font-size: 14px; color: rgba(255,255,255,0.85); display: flex; align-items: center; gap: 8px; }
        .admin-nav-link:hover, .admin-nav-link.active { background: rgba(255,255,255,0.14); color: #fff; font-weight: 600; }
        .admin-main { padding: 26px 30px; overflow-x: hidden; }
        .admin-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 22px; }
        .admin-title { font-family: 'Noto Serif Bengali', serif; font-size: 26px; font-weight: 700; }
        .card { background: var(--card); border: 1px solid var(--border); border-radius: 12px; padding: 20px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 14px; margin-bottom: 22px; }
        .stat-label { font-size: 12.5px; color: var(--muted); }
        .stat-value { font-size: 26px; font-weight: 800; margin-top: 4px; color: var(--ink); }
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 15px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; border: 1px solid transparent; font-family: inherit; }
        .btn-green { background: var(--green); color: #fff; }
        .btn-gold { background: var(--gold); color: var(--ink); }
        .btn-light { background: #fff; border-color: var(--border); color: var(--ink); }
        .btn-danger { background: #FCEBED; color: #A11D3B; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
        th, td { text-align: left; padding: 12px 10px; border-bottom: 1px solid var(--border); vertical-align: middle; }
        th { font-size: 12px; color: var(--muted); font-weight: 600; background: #FAF7F2; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; }
        .badge-pending { background: #FFF4D6; color: #8C5A00; }
        .badge-confirmed { background: #E3F1FD; color: #0B5394; }
        .badge-shipped { background: #EFE6FD; color: #5B21B6; }
        .badge-delivered { background: #E2F5EA; color: #0E4D2B; }
        .badge-cancelled { background: #FCEBED; color: #A11D3B; }
        .input { padding: 8px 12px; border: 1px solid var(--border); border-radius: 8px; font-family: inherit; font-size: 13.5px; background: #fff; }
        .alert-success { background: #E2F5EA; color: #0E4D2B; padding: 10px 14px; border-radius: 8px; margin-bottom: 16px; font-size: 13.5px; }
        @media (max-width: 820px) {
            .admin-shell { grid-template-columns: 1fr; }
            .admin-side { flex-direction: row; flex-wrap: wrap; align-items: center; }
            .admin-brand { border: none; margin: 0; padding: 4px 8px; }
            .admin-main { padding: 16px; }
        }
    </style>
</head>
<body>
    <div class="admin-shell">
        <aside class="admin-side">
            <div class="admin-brand">সতেজ খাদ্য <small style="font-weight:400;opacity:0.75;font-size:12px;">Admin</small></div>
            <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">📊 ড্যাশবোর্ড</a>
            <a href="{{ route('admin.orders') }}" class="admin-nav-link {{ request()->routeIs('admin.orders*') ? 'active' : '' }}">📦 অর্ডারসমূহ</a>
            <a href="{{ route('admin.products') }}" class="admin-nav-link {{ request()->routeIs('admin.products*') ? 'active' : '' }}">🍯 পণ্যসমূহ</a>
            <a href="{{ route('admin.orders.export') }}" class="admin-nav-link">⬇ CSV এক্সপোর্ট</a>
            <a href="{{ route('home') }}" target="_blank" class="admin-nav-link" style="margin-top:auto;">🌐 সাইট দেখুন</a>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="admin-nav-link" style="width:100%;background:none;border:none;cursor:pointer;text-align:left;">🚪 লগআউট</button>
            </form>
        </aside>

        <main class="admin-main">
            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>
