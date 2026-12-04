<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Training Institute')</title>
    <style>
        :root { --primary:#1d4ed8; --ink:#172033; --muted:#64748b; --line:#dbe3ef; --surface:#fff; --bg:#f4f7fb; --danger:#dc2626; }
        * { box-sizing:border-box; }
        body { margin:0; font-family:Inter,system-ui,-apple-system,"Segoe UI",sans-serif; color:var(--ink); background:var(--bg); }
        nav { background:#102a43; color:white; padding:0 24px; }
        nav .nav-inner { max-width:1100px; height:68px; margin:auto; display:flex; align-items:center; justify-content:space-between; gap:20px; }
        nav a { color:white; text-decoration:none; }
        .brand { font-size:1.1rem; font-weight:800; }
        .links { display:flex; gap:8px; }
        .links a { padding:10px 14px; border-radius:8px; }
        .links a:hover { background:rgba(255,255,255,.12); }
        main { max-width:1100px; margin:32px auto; padding:0 20px; }
        .card { background:var(--surface); border:1px solid var(--line); border-radius:12px; box-shadow:0 8px 24px rgba(15,23,42,.06); padding:24px; }
        .header { display:flex; align-items:center; justify-content:space-between; gap:16px; margin-bottom:20px; }
        h1 { margin:0; font-size:1.75rem; }
        .btn { display:inline-block; border:0; border-radius:8px; padding:10px 14px; background:var(--primary); color:white; text-decoration:none; font-weight:700; cursor:pointer; }
        .btn-secondary { background:#e8eef6; color:var(--ink); }
        .btn-danger { background:var(--danger); }
        .btn-sm { padding:7px 10px; font-size:.85rem; }
        .alert { border-radius:8px; padding:12px 14px; margin-bottom:16px; background:#dcfce7; color:#166534; }
        .errors { border-radius:8px; padding:12px 14px; margin-bottom:16px; background:#fee2e2; color:#991b1b; }
        .errors ul { margin:6px 0 0; }
        table { width:100%; border-collapse:collapse; }
        th, td { text-align:left; padding:12px; border-bottom:1px solid var(--line); }
        th { color:var(--muted); font-size:.78rem; text-transform:uppercase; letter-spacing:.04em; }
        .actions { display:flex; gap:8px; align-items:center; }
        form.inline { display:inline; }
        .grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:18px; }
        label { display:block; font-weight:700; margin-bottom:7px; }
        input, textarea, select { width:100%; border:1px solid #cbd5e1; border-radius:8px; padding:11px 12px; font:inherit; background:white; }
        textarea { min-height:120px; resize:vertical; }
        .field { margin-bottom:16px; }
        .check { display:flex; align-items:center; gap:8px; }
        .check input { width:auto; }
        .detail { display:grid; grid-template-columns:180px 1fr; gap:12px; }
        .detail dt { color:var(--muted); font-weight:700; }
        .detail dd { margin:0; }
        nav, main { width:100%; }
        @media (max-width:700px) {
            nav .nav-inner { height:auto; min-height:68px; align-items:flex-start; flex-direction:column; padding:12px 0; }
            .grid { grid-template-columns:1fr; }
            main { margin:20px auto; }
            .header { align-items:flex-start; }
            table, thead, tbody, tr, th, td { display:block; }
            thead { display:none; }
            tr { border:1px solid var(--line); border-radius:10px; margin-bottom:12px; padding:8px; }
            td { border:0; display:flex; justify-content:space-between; gap:12px; }
            td::before { content:attr(data-label); font-weight:700; color:var(--muted); }
            .detail { grid-template-columns:1fr; }
        }
    </style>
</head>
<body>
    <nav>
        <div class="nav-inner">
            <a class="brand" href="{{ route('students.index') }}">Training Institute</a>
            <div class="links">
                @auth
                    <a href="{{ route('students.index') }}">Students</a>
                    <a href="{{ route('courses.index') }}">Courses</a>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-sm" style="padding:10px 14px;">Log Out</button>
                    </form>
                @endauth
                @guest
                    <a href="{{ route('register') }}">Register</a>
                    <a href="{{ route('login') }}">Login</a>
                @endguest
            </div>
        </div>
    </nav>
    <main>
        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>
