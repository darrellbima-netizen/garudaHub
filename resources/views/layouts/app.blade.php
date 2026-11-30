<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'GarudaHub')</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #f4f5f7; color: #222; }
        header { background: #24458d; color: white; padding: 14px 22px; }
        .nav { max-width: 1050px; margin: auto; display: flex; align-items: center; gap: 22px; }
        .nav a { color: white; text-decoration: none; }
        .brand { font-weight: bold; font-size: 19px; margin-right: 8px; }
        .nav form { margin-left: auto; }
        .nav button { background: white; color: #24458d; border: 0; padding: 8px 13px; border-radius: 4px; cursor: pointer; }
        main { max-width: 950px; margin: 28px auto; padding: 0 16px; }
        .card { background: white; padding: 22px; margin-bottom: 18px; border: 1px solid #ddd; border-radius: 6px; }
        h1 { margin-top: 0; font-size: 26px; } h2 { font-size: 20px; margin-top: 0; }
        p { line-height: 1.5; }
        a { color: #24458d; }
        .btn, button { display: inline-block; background: #24458d; color: white; border: 0; border-radius: 4px; padding: 9px 14px; text-decoration: none; cursor: pointer; font-size: 14px; }
        .btn.secondary { background: #687386; }
        label { display: block; margin: 12px 0 5px; font-weight: bold; }
        input, textarea, select { width: 100%; padding: 10px; border: 1px solid #bbb; border-radius: 4px; font: inherit; }
        textarea { min-height: 95px; }
        .row { display: flex; gap: 14px; } .row > div { flex: 1; }
        .muted { color: #666; font-size: 14px; }
        .notice { padding: 11px 14px; border-radius: 4px; margin-bottom: 16px; background: #e5f5e9; color: #17632c; }
        .error { padding: 11px 14px; background: #fde8e8; color: #9b1c1c; margin-bottom: 14px; border-radius: 4px; }
        .tag { display: inline-block; background: #e8eefb; color: #24458d; padding: 4px 8px; border-radius: 12px; font-size: 12px; }
        .project-title { margin-bottom: 6px; }
        .actions { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
        @media (max-width: 600px) { .nav { flex-wrap: wrap; gap: 12px; } .row { display: block; } }
    </style>
</head>
<body>
<header>
    <nav class="nav">
        <a class="brand" href="{{ route('dashboard') }}">GarudaHub</a>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('projects.index') }}">Proyek</a>
        @auth
            <span style="margin-left:auto">{{ auth()->user()->nama }} ({{ auth()->user()->role }})</span>
            <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit">Keluar</button></form>
        @endauth
    </nav>
</header>
<main>
    @if(session('success')) <div class="notice">{{ session('success') }}</div> @endif
    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif
    @yield('content')
</main>
</body>
</html>
